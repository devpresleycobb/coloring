import { Transition } from '@headlessui/react';
import { Form, Link, usePage } from '@inertiajs/react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { send } from '@/routes/verification';
import ProfileController from '@/actions/App/Http/Controllers/Settings/ProfileController';

type Props = {
    mustVerifyEmail: boolean;
    status?: string;
};

export default function ProfileFormCard({ mustVerifyEmail, status }: Props) {
    const { auth } = usePage().props;

    return (
        <Card>
            <CardHeader>
                <CardTitle>Profile information</CardTitle>
                <CardDescription>
                    Update your name and email address.
                </CardDescription>
            </CardHeader>
            <CardContent>
                <Form
                    {...ProfileController.update.form({
                        user: auth.user.id,
                    })}
                    options={{ preserveScroll: true }}
                    className="space-y-6"
                >
                    {({ errors, processing, recentlySuccessful }) => (
                        <>
                            <div className="grid gap-2">
                                <Label htmlFor="name">Name</Label>
                                <Input
                                    id="name"
                                    name="name"
                                    required
                                    autoComplete="name"
                                    defaultValue={auth.user.name}
                                    placeholder="Full name"
                                />
                                <InputError message={errors.name} />
                            </div>

                            <div className="grid gap-2">
                                <Label htmlFor="email">Email address</Label>
                                <Input
                                    id="email"
                                    type="email"
                                    name="email"
                                    required
                                    autoComplete="username"
                                    defaultValue={auth.user.email}
                                    placeholder="Email address"
                                />
                                <InputError message={errors.email} />
                            </div>

                            {mustVerifyEmail &&
                                auth.user.email_verified_at === null && (
                                    <div className="space-y-2 text-sm text-muted-foreground">
                                        <p>Your email address is unverified.</p>
                                        <Button
                                            asChild
                                            variant="link"
                                            className="h-auto p-0"
                                        >
                                            <Link href={send()} as="button">
                                                Resend verification email
                                            </Link>
                                        </Button>

                                        {status ===
                                            'verification-link-sent' && (
                                            <p className="font-medium text-primary">
                                                A fresh verification link has
                                                been sent.
                                            </p>
                                        )}
                                    </div>
                                )}

                            <div className="flex items-center gap-4">
                                <Button
                                    disabled={processing}
                                    data-test="update-profile-button"
                                >
                                    Save changes
                                </Button>

                                <Transition
                                    show={recentlySuccessful}
                                    enter="transition ease-in-out"
                                    enterFrom="opacity-0"
                                    leave="transition ease-in-out"
                                    leaveTo="opacity-0"
                                >
                                    <p className="text-sm text-muted-foreground">
                                        Saved
                                    </p>
                                </Transition>
                            </div>
                        </>
                    )}
                </Form>
            </CardContent>
        </Card>
    );
}
