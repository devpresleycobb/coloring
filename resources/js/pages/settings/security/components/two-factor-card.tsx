import { Form } from '@inertiajs/react';
import { ShieldCheck } from 'lucide-react';
import { useState } from 'react';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { useTwoFactorAuth } from '@/hooks/use-two-factor-auth';
import TwoFactorRecoveryCodesCard from '@/pages/settings/security/components/two-factor-recovery-codes-card';
import TwoFactorSetupModal from '@/pages/settings/security/components/two-factor-setup-modal';
import { disable, enable } from '@/routes/two-factor';

type Props = {
    canManageTwoFactor: boolean;
    requiresConfirmation: boolean;
    twoFactorEnabled: boolean;
};

export default function TwoFactorCard({
    canManageTwoFactor,
    requiresConfirmation,
    twoFactorEnabled,
}: Props) {
    const {
        clearSetupData,
        errors,
        fetchRecoveryCodes,
        fetchSetupData,
        hasSetupData,
        manualSetupKey,
        qrCodeSvg,
        recoveryCodesList,
    } = useTwoFactorAuth();
    const [showSetupModal, setShowSetupModal] = useState(false);

    if (!canManageTwoFactor) {
        return null;
    }

    return (
        <>
            <Card>
                <CardHeader>
                    <CardTitle>Two-factor authentication</CardTitle>
                    <CardDescription>
                        Add an authenticator app check when you sign in.
                    </CardDescription>
                </CardHeader>
                <CardContent className="space-y-4">
                    {twoFactorEnabled ? (
                        <>
                            <p className="text-sm text-muted-foreground">
                                Two-factor authentication is currently enabled
                                for your account.
                            </p>

                            <Form {...disable.form()}>
                                {({ processing }) => (
                                    <Button
                                        variant="destructive"
                                        type="submit"
                                        disabled={processing}
                                    >
                                        Disable 2FA
                                    </Button>
                                )}
                            </Form>

                            <TwoFactorRecoveryCodesCard
                                errors={errors}
                                fetchRecoveryCodes={fetchRecoveryCodes}
                                recoveryCodesList={recoveryCodesList}
                            />
                        </>
                    ) : (
                        <>
                            <p className="text-sm text-muted-foreground">
                                When you enable two-factor authentication,
                                you&apos;ll be asked for a secure code from your
                                authenticator app whenever you sign in.
                            </p>

                            {hasSetupData ? (
                                <Button onClick={() => setShowSetupModal(true)}>
                                    <ShieldCheck className="size-4" />
                                    Continue setup
                                </Button>
                            ) : (
                                <Form
                                    {...enable.form()}
                                    onSuccess={() => setShowSetupModal(true)}
                                >
                                    {({ processing }) => (
                                        <Button
                                            type="submit"
                                            disabled={processing}
                                        >
                                            Enable 2FA
                                        </Button>
                                    )}
                                </Form>
                            )}
                        </>
                    )}
                </CardContent>
            </Card>

            <TwoFactorSetupModal
                clearSetupData={clearSetupData}
                errors={errors}
                fetchSetupData={fetchSetupData}
                isOpen={showSetupModal}
                manualSetupKey={manualSetupKey}
                onClose={() => setShowSetupModal(false)}
                qrCodeSvg={qrCodeSvg}
                requiresConfirmation={requiresConfirmation}
                twoFactorEnabled={twoFactorEnabled}
            />
        </>
    );
}
