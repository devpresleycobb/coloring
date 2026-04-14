import { Head } from '@inertiajs/react';
import type { PropsWithChildren } from 'react';
import AppLayout from '@/layouts/app-layout';
import SettingsLayout from '@/layouts/settings/layout';
import type { BreadcrumbItem } from '@/types';

type Props = PropsWithChildren<{
    breadcrumbs: BreadcrumbItem[];
    title: string;
}>;

export default function SettingsPage({ breadcrumbs, children, title }: Props) {
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title={title} />

            <h1 className="sr-only">{title}</h1>

            <SettingsLayout>{children}</SettingsLayout>
        </AppLayout>
    );
}
