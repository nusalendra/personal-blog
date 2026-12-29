import { CalendarDays, MapPin } from 'lucide-react';
import { useEffect, useRef, useState } from 'react';
import type { Experience } from '@/lib/portfolio';
import { cn } from '@/lib/utils';

export function ExperienceCard({ experience }: { experience: Experience }) {
    const [isExpanded, setIsExpanded] = useState(false);
    const [hasOverflow, setHasOverflow] = useState(false);
    const descriptionRef = useRef<HTMLParagraphElement>(null);
    const contentId = `experience-${experience.id}-content`;

    useEffect(() => {
        const description = descriptionRef.current;

        if (!description) {
            return;
        }

        const observer = new ResizeObserver(() => {
            const lineHeight = Number.parseFloat(
                getComputedStyle(description).lineHeight,
            );
            setHasOverflow(description.scrollHeight > lineHeight * 3 + 1);
        });

        observer.observe(description);

        return () => observer.disconnect();
    }, [experience]);

    return (
        <article className="experience-card flex h-full min-w-0 flex-col rounded-2xl border border-[var(--line)] bg-[var(--paper)] p-6 sm:p-7">
            <div className="flex min-h-24 items-start gap-4">
                <span
                    aria-hidden="true"
                    className="flex size-14 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-[var(--line)] bg-white"
                >
                    <img
                        src={experience.logo}
                        alt=""
                        width={56}
                        height={56}
                        loading="lazy"
                        decoding="async"
                        className={cn(
                            'size-full object-contain',
                            experience.id === 'sushi-key' && 'p-1',
                        )}
                    />
                </span>
                <div className="min-w-0 flex-1">
                    <div className="flex flex-wrap items-center gap-2.5">
                        <h3 className="text-lg leading-7 font-semibold tracking-tight">
                            {experience.title}
                        </h3>
                        {experience.isCurrent && (
                            <span className="rounded-full border border-[var(--olive)]/30 bg-[var(--wash)] px-2.5 py-1 font-mono text-[9px] tracking-wide text-[var(--olive)] uppercase">
                                Saat ini
                            </span>
                        )}
                    </div>
                    <p className="mt-1 text-xs leading-6 text-[var(--muted-ink)]">
                        {experience.company}
                    </p>
                    <p className="mt-2 flex items-start gap-1.5 text-[10px] leading-5 text-[var(--muted-ink)]">
                        <MapPin
                            className="mt-1 size-3 shrink-0"
                            aria-hidden="true"
                        />
                        <span>{experience.location}</span>
                    </p>
                </div>
            </div>
            <div id={contentId} className="mt-6 flex flex-col gap-6">
                {experience.positions.map((position, index) => (
                    <div
                        key={`${position.role}-${position.period}`}
                        hidden={!isExpanded && index > 0}
                        className="experience-position border-l-2 border-[var(--line)] pl-4"
                    >
                        <h4 className="text-sm leading-6 font-medium">
                            {position.role}
                        </h4>
                        <div className="mt-2 flex min-h-8 flex-wrap items-center gap-2">
                            <span className="inline-flex min-h-7 items-center gap-1.5 rounded-full bg-[var(--wash)] px-2.5 py-2 font-mono text-[10px] leading-none text-[var(--muted-ink)]">
                                <CalendarDays
                                    className="block size-3 shrink-0"
                                    aria-hidden="true"
                                />
                                <span className="block [text-box:trim-both_cap_alphabetic]">
                                    {position.period}
                                </span>
                            </span>
                            {position.employment && (
                                <span className="rounded-full border border-[var(--line)] px-2.5 py-1 font-mono text-[9px] leading-5 text-[var(--muted-ink)]">
                                    {position.employment}
                                </span>
                            )}
                        </div>
                        <p
                            ref={index === 0 ? descriptionRef : undefined}
                            className={cn(
                                'mt-3 text-xs leading-7 text-[var(--muted-ink)]',
                                index === 0 && 'min-h-21',
                                !isExpanded && index === 0 && 'line-clamp-3',
                            )}
                        >
                            {[
                                position.description,
                                ...position.highlights,
                            ].join(' ')}
                        </p>
                    </div>
                ))}
            </div>
            <div className="mt-auto min-h-11 pt-4">
                {(hasOverflow || experience.positions.length > 1) && (
                    <button
                        type="button"
                        aria-expanded={isExpanded}
                        aria-controls={contentId}
                        aria-label={`${isExpanded ? 'View less' : 'View more'}: ${experience.title}`}
                        onClick={() => setIsExpanded((expanded) => !expanded)}
                        className="text-xs leading-7 font-medium text-[var(--olive)] underline-offset-4 hover:underline"
                    >
                        {isExpanded ? 'View less' : 'View more'}
                    </button>
                )}
            </div>
        </article>
    );
}
