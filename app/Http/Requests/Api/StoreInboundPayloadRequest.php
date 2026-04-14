<?php

namespace App\Http\Requests\Api;

use Illuminate\Contracts\Validation\Validator as ValidatorContract;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Validator;
use JsonException;

class StoreInboundPayloadRequest extends FormRequest
{
    protected mixed $decodedPayload = null;

    protected bool $decodedPayloadResolved = false;

    protected bool $payloadIsValidJson = false;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'payload' => ['required', 'array'],
        ];
    }

    /**
     * Get the data to be validated from the request.
     *
     * @return array<string, mixed>
     */
    public function validationData(): array
    {
        return [
            'payload' => $this->decodedPayload(),
        ];
    }

    /**
     * Configure the validator instance.
     *
     * @return array<int, \Closure(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if (! $this->isJson()) {
                    $validator->errors()->add('payload', 'The request content type must be application/json.');
                }

                if (! $this->hasValidJsonPayload()) {
                    $validator->errors()->add('payload', 'The request body must contain valid JSON.');
                }

                if ($this->allFiles() !== []) {
                    $validator->errors()->add('payload', 'File uploads are not supported for this endpoint.');
                }

                if (strlen($this->getContent()) > $this->maxPayloadBytes()) {
                    $validator->errors()->add(
                        'payload',
                        'The request body exceeds the configured payload limit of '.config('ingestion.max_payload_kilobytes').' KB.',
                    );
                }
            },
        ];
    }

    /**
     * Get the decoded JSON payload.
     *
     * @return array<mixed>
     */
    public function payload(): array
    {
        $payload = $this->decodedPayload();

        return is_array($payload) ? $payload : [];
    }

    /**
     * Get the validation error messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'payload.required' => 'The request body must contain a JSON payload.',
            'payload.array' => 'The request body must be a JSON object or array.',
        ];
    }

    protected function failedValidation(ValidatorContract $validator): void
    {
        throw new HttpResponseException(response()->json([
            'message' => 'The given data was invalid.',
            'errors' => $validator->errors(),
        ], 422));
    }

    protected function hasValidJsonPayload(): bool
    {
        $this->decodedPayload();

        return $this->payloadIsValidJson;
    }

    protected function decodedPayload(): mixed
    {
        if ($this->decodedPayloadResolved) {
            return $this->decodedPayload;
        }

        $this->decodedPayloadResolved = true;

        try {
            $this->decodedPayload = json_decode($this->getContent(), true, 512, JSON_THROW_ON_ERROR);
            $this->payloadIsValidJson = true;
        } catch (JsonException) {
            $this->decodedPayload = null;
            $this->payloadIsValidJson = false;
        }

        return $this->decodedPayload;
    }

    protected function maxPayloadBytes(): int
    {
        return max((int) config('ingestion.max_payload_kilobytes', 512), 1) * 1024;
    }
}
