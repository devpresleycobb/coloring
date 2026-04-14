import { Form } from '@inertiajs/react';
import { Eye, EyeOff, LockKeyhole, RefreshCw } from 'lucide-react';
import { useCallback, useEffect, useRef, useState } from 'react';
import AlertError from '@/components/alert-error';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { regenerateRecoveryCodes } from '@/routes/two-factor';

type Props = {
    errors: string[];
    fetchRecoveryCodes: () => Promise<void>;
    recoveryCodesList: string[];
};

export default function TwoFactorRecoveryCodesCard({
    errors,
    fetchRecoveryCodes,
    recoveryCodesList,
}: Props) {
    const [codesAreVisible, setCodesAreVisible] = useState(false);
    const codesSectionRef = useRef<HTMLDivElement | null>(null);
    const canRegenerateCodes = recoveryCodesList.length > 0 && codesAreVisible;

    const toggleCodesVisibility = useCallback(async () => {
        if (!codesAreVisible && !recoveryCodesList.length) {
            await fetchRecoveryCodes();
        }

        setCodesAreVisible(!codesAreVisible);

        if (!codesAreVisible) {
            setTimeout(() => {
                codesSectionRef.current?.scrollIntoView({
                    behavior: 'smooth',
                    block: 'nearest',
                });
            });
        }
    }, [codesAreVisible, fetchRecoveryCodes, recoveryCodesList.length]);

    useEffect(() => {
        if (!recoveryCodesList.length) {
            fetchRecoveryCodes();
        }
    }, [fetchRecoveryCodes, recoveryCodesList.length]);

    const RecoveryCodeIcon = codesAreVisible ? EyeOff : Eye;

    return (
        <Card>
            <CardHeader>
                <CardTitle className="flex items-center gap-3">
                    <LockKeyhole className="size-4" aria-hidden="true" />
                    2FA recovery codes
                </CardTitle>
                <CardDescription>
                    Store these backup codes somewhere secure so you can still
                    access your account if you lose your authenticator device.
                </CardDescription>
            </CardHeader>
            <CardContent className="space-y-4">
                <div className="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <Button
                        onClick={toggleCodesVisibility}
                        className="w-fit"
                        aria-expanded={codesAreVisible}
                        aria-controls="recovery-codes-section"
                    >
                        <RecoveryCodeIcon
                            className="size-4"
                            aria-hidden="true"
                        />
                        {codesAreVisible ? 'Hide' : 'View'} recovery codes
                    </Button>

                    {canRegenerateCodes && (
                        <Form
                            {...regenerateRecoveryCodes.form()}
                            options={{ preserveScroll: true }}
                            onSuccess={fetchRecoveryCodes}
                        >
                            {({ processing }) => (
                                <Button
                                    variant="secondary"
                                    type="submit"
                                    disabled={processing}
                                    aria-describedby="regenerate-warning"
                                >
                                    <RefreshCw className="size-4" />
                                    Regenerate codes
                                </Button>
                            )}
                        </Form>
                    )}
                </div>

                <div
                    id="recovery-codes-section"
                    className={`overflow-hidden transition-all duration-300 ${codesAreVisible ? 'max-h-96 opacity-100' : 'max-h-0 opacity-0'}`}
                    aria-hidden={!codesAreVisible}
                >
                    {errors.length ? (
                        <AlertError errors={errors} />
                    ) : (
                        <div className="space-y-3">
                            <div
                                ref={codesSectionRef}
                                className="grid gap-1 rounded-lg border bg-muted/40 p-4 font-mono text-sm"
                                role="list"
                                aria-label="Recovery codes"
                            >
                                {recoveryCodesList.length
                                    ? recoveryCodesList.map((code, index) => (
                                          <div
                                              key={index}
                                              role="listitem"
                                              className="select-text"
                                          >
                                              {code}
                                          </div>
                                      ))
                                    : Array.from({ length: 8 }, (_, index) => (
                                          <div
                                              key={index}
                                              className="h-4 animate-pulse rounded bg-border"
                                              aria-hidden="true"
                                          />
                                      ))}
                            </div>

                            <p
                                id="regenerate-warning"
                                className="text-xs text-muted-foreground"
                            >
                                Each recovery code works once. Regenerate them
                                any time you need a fresh set.
                            </p>
                        </div>
                    )}
                </div>
            </CardContent>
        </Card>
    );
}
