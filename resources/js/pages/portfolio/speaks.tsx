import { Head } from '@inertiajs/react';
import { CalendarDays, MapPin } from 'lucide-react';
import { SpeakingGallery } from '@/components/speaking-gallery';
import type { Talk } from '@/lib/portfolio';
import { usePortfolioProfile } from '@/hooks/use-portfolio-profile';

export default function Talks({ talks }: { talks: Talk[] }) {
    const profile = usePortfolioProfile();
    return (
        <>
            <Head title="Talks" />
            <section
                aria-labelledby="talks-title"
                className="mt-8 mb-8 overflow-hidden rounded-xl border border-[var(--line)] bg-white dark:bg-[#191919]"
            >
                <h1 id="talks-title" className="sr-only">
                    Talks
                </h1>
                <img
                    src={profile.banners.talks}
                    alt="Ilustrasi pembicara berbagi pengetahuan, ide, dan pengalaman di depan peserta"
                    width={1774}
                    height={887}
                    fetchPriority="high"
                    decoding="async"
                    className="block h-44 w-full object-cover object-center sm:h-auto dark:invert-[0.9]"
                />
            </section>
            <section
                aria-label="Kegiatan sebagai pembicara"
                className="flex flex-col gap-7"
            >
                {talks.map((talk) => (
                    <article
                        key={talk.id}
                        aria-labelledby={`${talk.id}-title`}
                        className="grid min-w-0 gap-7 rounded-2xl border border-[var(--line)] p-5 sm:p-7 md:grid-cols-[0.85fr_1fr] md:gap-9"
                    >
                        {talk.photos.length > 0 && (
                            <SpeakingGallery photos={talk.photos} />
                        )}
                        <div className="min-w-0 py-1 md:py-4">
                            <div className="mb-5 flex flex-wrap items-center gap-3 text-[10px] text-[var(--muted-ink)]">
                                <span className="rounded-full bg-[var(--wash)] px-3 py-1.5 font-mono text-[var(--olive)]">
                                    {talk.format}
                                </span>
                                <time
                                    dateTime={talk.dateTime}
                                    className="inline-flex items-center gap-1.5"
                                >
                                    <CalendarDays
                                        className="size-3.5"
                                        aria-hidden="true"
                                    />
                                    {talk.date}
                                </time>
                            </div>
                            <h2
                                id={`${talk.id}-title`}
                                className="max-w-md text-2xl leading-snug font-semibold tracking-tight sm:text-3xl"
                            >
                                {talk.title}
                            </h2>
                            <p className="mt-3 text-xs leading-6 text-[var(--olive)]">
                                {talk.event}
                            </p>
                            {talk.location && (
                                <p className="mt-3 flex items-start gap-1.5 text-xs leading-6 text-[var(--muted-ink)]">
                                    <MapPin
                                        className="mt-1 size-3.5 shrink-0"
                                        aria-hidden="true"
                                    />
                                    {talk.location}
                                </p>
                            )}
                            <div className="mt-6 flex flex-col gap-4 border-t border-[var(--line)] pt-6 text-sm leading-7 text-[var(--muted-ink)]">
                                {talk.paragraphs.map((paragraph) => (
                                    <p key={paragraph}>{paragraph}</p>
                                ))}
                            </div>
                        </div>
                    </article>
                ))}
            </section>
        </>
    );
}
