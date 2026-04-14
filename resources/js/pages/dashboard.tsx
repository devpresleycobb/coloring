import { Head } from '@inertiajs/react';
import { Sparkles, Flame, Rocket, Wand2, Zap, BrainCircuit, Clock3, ArrowUpRight } from 'lucide-react';

import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import AppLayout from '@/layouts/app-layout';
import type { BreadcrumbItem } from '@/types';
import { dashboard } from '@/routes';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard(),
    },
];

const sparks = [
    {
        title: 'Launch a tiny product in a weekend',
        description: 'An AI-assisted niche finder that turns random obsessions into crisp SaaS concepts.',
        energy: 92,
        vibe: 'High momentum',
        icon: Rocket,
    },
    {
        title: 'Turn boring metrics into a story',
        description: 'Translate analytics into plain-English narratives so the dashboard feels alive instead of clinical.',
        energy: 81,
        vibe: 'Clear signal',
        icon: BrainCircuit,
    },
    {
        title: 'Make onboarding actually delightful',
        description: 'Replace the usual checklist with a playful mission control sequence that rewards progress.',
        energy: 76,
        vibe: 'Quietly magical',
        icon: Wand2,
    },
];

const experiments = [
    {
        label: 'Signal',
        value: '13 rising ideas',
        tone: 'from-emerald-500/20 to-emerald-500/5',
    },
    {
        label: 'Velocity',
        value: '2.4× prototype pace',
        tone: 'from-sky-500/20 to-sky-500/5',
    },
    {
        label: 'Noise',
        value: 'Down 38%',
        tone: 'from-violet-500/20 to-violet-500/5',
    },
];

const rituals = [
    'Capture one weird idea before lunch.',
    'Kill one feature that tries too hard.',
    'Ship one thing that feels a little alive.',
];

function EnergyBar({ value }: { value: number }) {
    return (
        <div className="space-y-2">
            <div className="flex items-center justify-between text-xs text-muted-foreground">
                <span>Creative energy</span>
                <span>{value}%</span>
            </div>
            <div className="h-2 rounded-full bg-white/10">
                <div
                    className="h-2 rounded-full bg-gradient-to-r from-fuchsia-500 via-sky-400 to-emerald-400 transition-all"
                    style={{ width: `${value}%` }}
                />
            </div>
        </div>
    );
}

export default function Dashboard() {
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Dashboard" />

            <div className="flex h-full flex-1 flex-col gap-6 overflow-x-auto rounded-xl p-4 md:p-6">
                <section className="relative overflow-hidden rounded-3xl border border-white/10 bg-[radial-gradient(circle_at_top_left,_rgba(217,70,239,0.24),_transparent_28%),radial-gradient(circle_at_top_right,_rgba(59,130,246,0.22),_transparent_24%),linear-gradient(135deg,_rgba(15,23,42,0.96),_rgba(9,9,11,0.98))] px-6 py-8 text-white shadow-2xl md:px-8 md:py-10">
                    <div className="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.06)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.06)_1px,transparent_1px)] bg-[size:32px_32px] opacity-20" />
                    <div className="absolute -left-12 top-10 size-40 rounded-full bg-fuchsia-500/20 blur-3xl" />
                    <div className="absolute bottom-0 right-0 size-56 rounded-full bg-sky-500/20 blur-3xl" />

                    <div className="relative grid gap-8 lg:grid-cols-[1.4fr_0.9fr] lg:items-end">
                        <div className="space-y-5">
                            <Badge className="rounded-full border-white/15 bg-white/10 px-3 py-1 text-white backdrop-blur" variant="outline">
                                <Sparkles className="size-3.5" />
                                Idea Forge
                            </Badge>

                            <div className="space-y-3">
                                <h1 className="max-w-3xl text-4xl font-semibold tracking-tight text-balance md:text-5xl">
                                    A dashboard that feels less like admin and more like a launchpad.
                                </h1>
                                <p className="max-w-2xl text-sm leading-6 text-white/70 md:text-base">
                                    I turned the starter dashboard into a concept lab: part product strategy wall, part creative control panel,
                                    part gentle nudge to ship something weird and good.
                                </p>
                            </div>

                            <div className="flex flex-wrap gap-3">
                                <Button className="rounded-full bg-white text-slate-950 hover:bg-white/90">
                                    <Rocket className="size-4" />
                                    Start experiment
                                </Button>
                                <Button className="rounded-full border-white/15 bg-white/10 text-white hover:bg-white/15" variant="outline">
                                    <Flame className="size-4" />
                                    View heatmap
                                </Button>
                            </div>
                        </div>

                        <Card className="border-white/10 bg-white/8 py-0 text-white shadow-none backdrop-blur-xl">
                            <CardHeader className="px-5 pt-5">
                                <CardDescription className="text-white/60">Current ignition</CardDescription>
                                <CardTitle className="flex items-center gap-2 text-2xl text-white">
                                    <Zap className="size-5 text-amber-300" />
                                    Prototype pulse
                                </CardTitle>
                            </CardHeader>
                            <CardContent className="space-y-4 px-5 pb-5">
                                <EnergyBar value={87} />
                                <div className="grid grid-cols-3 gap-3 text-center">
                                    <div className="rounded-2xl border border-white/10 bg-black/20 p-3">
                                        <div className="text-lg font-semibold">09</div>
                                        <div className="text-xs text-white/60">drafts</div>
                                    </div>
                                    <div className="rounded-2xl border border-white/10 bg-black/20 p-3">
                                        <div className="text-lg font-semibold">04</div>
                                        <div className="text-xs text-white/60">keepers</div>
                                    </div>
                                    <div className="rounded-2xl border border-white/10 bg-black/20 p-3">
                                        <div className="text-lg font-semibold">01</div>
                                        <div className="text-xs text-white/60">shipping</div>
                                    </div>
                                </div>
                            </CardContent>
                        </Card>
                    </div>
                </section>

                <section className="grid gap-4 md:grid-cols-3">
                    {experiments.map((item) => (
                        <div
                            key={item.label}
                            className={`rounded-2xl border border-border/60 bg-gradient-to-br ${item.tone} from-10% to-90% p-[1px] shadow-sm`}
                        >
                            <div className="rounded-[calc(theme(borderRadius.2xl)-1px)] bg-background/95 p-5 backdrop-blur">
                                <div className="text-sm text-muted-foreground">{item.label}</div>
                                <div className="mt-2 text-2xl font-semibold tracking-tight">{item.value}</div>
                            </div>
                        </div>
                    ))}
                </section>

                <section className="grid gap-6 xl:grid-cols-[1.3fr_0.7fr]">
                    <Card className="border-border/60 bg-background/80 py-0 shadow-sm backdrop-blur">
                        <CardHeader className="px-6 pt-6">
                            <div className="flex items-center justify-between gap-3">
                                <div>
                                    <CardTitle className="text-xl">Fresh sparks</CardTitle>
                                    <CardDescription>
                                        Three directions this product could go if we wanted it to feel unusually alive.
                                    </CardDescription>
                                </div>
                                <Badge variant="secondary" className="rounded-full px-3 py-1">
                                    <Clock3 className="size-3.5" />
                                    updated just now
                                </Badge>
                            </div>
                        </CardHeader>
                        <CardContent className="grid gap-4 px-6 pb-6 lg:grid-cols-3">
                            {sparks.map((spark) => {
                                const Icon = spark.icon;

                                return (
                                    <div
                                        key={spark.title}
                                        className="group rounded-2xl border border-border/60 bg-linear-to-b from-background to-muted/30 p-5 transition-transform duration-200 hover:-translate-y-1"
                                    >
                                        <div className="mb-4 flex items-start justify-between gap-3">
                                            <div className="rounded-2xl bg-primary/10 p-3 text-primary">
                                                <Icon className="size-5" />
                                            </div>
                                            <Badge variant="outline" className="rounded-full">
                                                {spark.vibe}
                                            </Badge>
                                        </div>

                                        <div className="space-y-3">
                                            <h3 className="text-base font-semibold leading-6">{spark.title}</h3>
                                            <p className="text-sm leading-6 text-muted-foreground">{spark.description}</p>
                                            <EnergyBar value={spark.energy} />
                                        </div>

                                        <button className="mt-5 inline-flex items-center gap-2 text-sm font-medium text-primary transition-colors hover:text-primary/80">
                                            Explore concept
                                            <ArrowUpRight className="size-4" />
                                        </button>
                                    </div>
                                );
                            })}
                        </CardContent>
                    </Card>

                    <div className="grid gap-6">
                        <Card className="border-border/60 bg-background/80 py-0 shadow-sm backdrop-blur">
                            <CardHeader className="px-6 pt-6">
                                <CardTitle>Build ritual</CardTitle>
                                <CardDescription>A tiny operating system for making better things.</CardDescription>
                            </CardHeader>
                            <CardContent className="space-y-3 px-6 pb-6">
                                {rituals.map((ritual, index) => (
                                    <div key={ritual} className="flex items-start gap-3 rounded-2xl border border-border/60 bg-muted/30 p-4">
                                        <div className="flex size-7 shrink-0 items-center justify-center rounded-full bg-primary/10 text-sm font-semibold text-primary">
                                            {index + 1}
                                        </div>
                                        <p className="text-sm leading-6 text-muted-foreground">{ritual}</p>
                                    </div>
                                ))}
                            </CardContent>
                        </Card>

                        <Card className="overflow-hidden border-border/60 bg-[linear-gradient(160deg,rgba(99,102,241,0.12),rgba(16,185,129,0.08),rgba(255,255,255,0.02))] py-0 shadow-sm">
                            <CardHeader className="px-6 pt-6">
                                <CardTitle className="flex items-center gap-2">
                                    <Sparkles className="size-4 text-fuchsia-500" />
                                    Why this is interesting
                                </CardTitle>
                            </CardHeader>
                            <CardContent className="px-6 pb-6 text-sm leading-6 text-muted-foreground">
                                Instead of a blank starter dashboard, this gives the app a point of view. It feels like a product with ambition,
                                not just scaffolding waiting for permission to matter.
                            </CardContent>
                        </Card>
                    </div>
                </section>
            </div>
        </AppLayout>
    );
}
