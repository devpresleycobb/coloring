import { usePage } from '@inertiajs/react';
import { ShieldCheck, UserRound } from 'lucide-react';
import SettingsPage from '@/pages/settings/components/settings-page';
import SettingsResourceLinkCard from '@/pages/settings/components/settings-resource-link-card';
import type { BreadcrumbItem } from '@/types';
import { index } from '@/routes/settings';
import { edit as editProfile } from '@/routes/settings/profile';
import { edit as editSecurity } from '@/routes/settings/security';

export default function SettingsIndex() {
    const { auth } = usePage().props;

    const breadcrumbs: BreadcrumbItem[] = [
        {
            title: 'Settings',
            href: index(),
        },
    ];

    return (
        <SettingsPage breadcrumbs={breadcrumbs} title="Settings">
            <div className="grid gap-4 sm:grid-cols-2">
                <SettingsResourceLinkCard
                    title="Profile"
                    description="Update your account details and manage account deletion."
                    href={editProfile(auth.user.id)}
                    icon={UserRound}
                />
                <SettingsResourceLinkCard
                    title="Security"
                    description="Change your password and manage two-factor authentication."
                    href={editSecurity(auth.user.id)}
                    icon={ShieldCheck}
                />
            </div>
        </SettingsPage>
    );
}
