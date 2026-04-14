import { usePage } from '@inertiajs/react';
import SettingsPage from '@/pages/settings/components/settings-page';
import DeleteAccountCard from '@/pages/settings/profile/components/delete-account-card';
import ProfileFormCard from '@/pages/settings/profile/components/profile-form-card';
import type { BreadcrumbItem } from '@/types';
import { index } from '@/routes/settings';
import { edit as editProfile } from '@/routes/settings/profile';

type Props = {
    mustVerifyEmail: boolean;
    status?: string;
};

export default function EditProfile({ mustVerifyEmail, status }: Props) {
    const { auth } = usePage().props;

    const breadcrumbs: BreadcrumbItem[] = [
        {
            title: 'Settings',
            href: index(),
        },
        {
            title: 'Profile',
            href: editProfile(auth.user.id),
        },
    ];

    return (
        <SettingsPage breadcrumbs={breadcrumbs} title="Profile settings">
            <div className="space-y-6">
                <ProfileFormCard
                    mustVerifyEmail={mustVerifyEmail}
                    status={status}
                />
                <DeleteAccountCard />
            </div>
        </SettingsPage>
    );
}
