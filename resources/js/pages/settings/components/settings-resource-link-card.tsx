import type { InertiaLinkProps } from '@inertiajs/react';
import { Link } from '@inertiajs/react';
import type { LucideIcon } from 'lucide-react';
import { ArrowRight } from 'lucide-react';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardFooter,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';

type Props = {
    description: string;
    href: NonNullable<InertiaLinkProps['href']>;
    icon: LucideIcon;
    title: string;
};

export default function SettingsResourceLinkCard({
    description,
    href,
    icon: Icon,
    title,
}: Props) {
    return (
        <Card className="h-full">
            <CardHeader className="space-y-3">
                <div className="flex size-10 items-center justify-center rounded-lg border bg-muted">
                    <Icon className="size-5" aria-hidden="true" />
                </div>
                <div className="space-y-1">
                    <CardTitle>{title}</CardTitle>
                    <CardDescription>{description}</CardDescription>
                </div>
            </CardHeader>
            <CardContent className="text-sm text-muted-foreground">
                Keep this area resource-driven so its controller, route, and
                page structure all stay aligned.
            </CardContent>
            <CardFooter>
                <Button
                    asChild
                    variant="outline"
                    className="w-full justify-between"
                >
                    <Link href={href}>
                        Open {title}
                        <ArrowRight className="size-4" aria-hidden="true" />
                    </Link>
                </Button>
            </CardFooter>
        </Card>
    );
}
