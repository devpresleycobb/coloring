import { usePage } from '@inertiajs/react';
import SettingsPage from '@/pages/settings/components/settings-page';
import PasswordUpdateCard from '@/pages/settings/security/components/password-update-card';
import TwoFactorCard from '@/pages/settings/security/components/two-factor-card';
import type { BreadcrumbItem } from '@/types';
import { index } from '@/routes/settings';
import { edit as editSecurity } from '@/routes/settings/security';

type Props = {
    canManageTwoFactor?: boolean;
    requiresConfirmation?: boolean;
    twoFactorEnabled?: boolean;
};

export default function EditSecurity({
    canManageTwoFactor = false,
    requiresConfirmation = false,
    twoFactorEnabled = false,
}: Props) {
    const { auth } = usePage().props;

    const breadcrumbs: BreadcrumbItem[] = [
        {
            title: 'Settings',
            href: index(),
        },
        {
            title: 'Security',
            href: editSecurity(auth.user.id),
        },
    ];

    return (
        <SettingsPage breadcrumbs={breadcrumbs} title="Security settings">
            <div className="space-y-6">
                <PasswordUpdateCard />
                <TwoFactorCard
                    canManageTwoFactor={canManageTwoFactor}
                    requiresConfirmation={requiresConfirmation}
                    twoFactorEnabled={twoFactorEnabled}
                />
            </div>
        </SettingsPage>
    );
}
