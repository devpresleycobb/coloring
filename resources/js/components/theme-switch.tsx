import { Moon, Sun } from 'lucide-react';
import { Switch } from '@/components/ui/switch';
import { useAppearance } from '@/hooks/use-appearance';
import { cn } from '@/lib/utils';

type Props = {
    className?: string;
    compact?: boolean;
};

export function ThemeSwitch({ className, compact = false }: Props) {
    const { resolvedAppearance, updateAppearance } = useAppearance();
    const isDarkMode = resolvedAppearance === 'dark';

    return (
        <div
            role="group"
            aria-label="Theme preference"
            className={cn(
                'inline-flex items-center gap-2 rounded-full border border-border bg-background/80 px-2 py-1 shadow-xs backdrop-blur-sm',
                compact && 'gap-1.5 px-1.5',
                className,
            )}
        >
            <Sun
                className={cn(
                    'size-4 transition-colors',
                    isDarkMode ? 'text-muted-foreground' : 'text-foreground',
                )}
                aria-hidden="true"
            />
            <Switch
                size={compact ? 'sm' : 'default'}
                checked={isDarkMode}
                aria-label={
                    isDarkMode ? 'Switch to light mode' : 'Switch to dark mode'
                }
                onCheckedChange={(checked) =>
                    updateAppearance(checked ? 'dark' : 'light')
                }
            />
            <Moon
                className={cn(
                    'size-4 transition-colors',
                    isDarkMode ? 'text-foreground' : 'text-muted-foreground',
                )}
                aria-hidden="true"
            />
        </div>
    );
}
