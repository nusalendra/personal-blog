import { Link } from '@inertiajs/react';
import { ArrowRight, ArrowUpRight } from 'lucide-react';
import type { ReactNode } from 'react';
import { useEffect, useRef, useState } from 'react';
import type { PortfolioProject } from '@/lib/portfolio';
import type { BlogPost } from '@/lib/portfolio';
import { blog } from '@/routes';

export function PageHeading({
    number,
    label,
    title,
    description,
}: {
    number: string;
    label: string;
    title: ReactNode;
    description: string;
}) {
    return (
        <div className="page-heading grid gap-8 pt-14 pb-12 md:grid-cols-[1fr_0.7fr] md:items-end md:pt-20 md:pb-16">
            <div>
                <p className="eyebrow mb-6">
                    <span className="text-[var(--olive)]">{number}</span> /{' '}
                    {label}
                </p>
                <h1 className="font-serif text-5xl leading-[1.08] tracking-[-0.045em] sm:text-6xl">
                    {title}
                </h1>
            </div>
            <p className="max-w-md text-base leading-8 text-[var(--muted-ink)] md:justify-self-end">
                {description}
            </p>
        </div>
    );
}

export function SectionHeading({
    number,
    title,
    href,
    linkLabel,
}: {
    number: string;
    title: string;
    href?: string;
    linkLabel?: string;
}) {
    return (
        <div className="mb-7 flex flex-wrap items-center justify-between gap-4">
            <div className="flex items-center gap-3">
                <span className="font-mono text-xs text-[var(--muted-ink)]">
                    {number}
                </span>
                <h2 className="text-xl font-medium tracking-tight">{title}</h2>
            </div>
            {href && (
                <Link href={href} className="text-link text-xs">
                    {linkLabel}
                    <ArrowUpRight className="size-4" />
                </Link>
            )}
        </div>
    );
}

export function ProjectCard({ project }: { project: PortfolioProject }) {
    const [isExpanded, setIsExpanded] = useState(false);
    const [hasOverflow, setHasOverflow] = useState(false);
    const descriptionRef = useRef<HTMLParagraphElement>(null);
    const descriptionId = `${project.id}-description`;

    useEffect(() => {
        const description = descriptionRef.current;

        if (!description) {
            return;
        }

        const observer = new ResizeObserver(() => {
            const lineHeight = Number.parseFloat(
                getComputedStyle(description).lineHeight,
            );

            setHasOverflow(description.scrollHeight > lineHeight * 4 + 1);
        });

        observer.observe(description);

        return () => observer.disconnect();
    }, [project.description]);

    return (
        <article
            id={project.id}
            className="project-card flex h-full scroll-mt-8 flex-col rounded-xl border border-[var(--line)] bg-[var(--paper)] p-6 sm:p-7"
        >
            <div className="mb-4 flex flex-wrap items-center justify-between gap-3 font-mono text-[10px] text-[var(--muted-ink)]">
                <span className="rounded-full bg-[var(--wash)] px-2.5 py-1.5 text-[var(--olive)]">
                    {project.category}
                </span>
                <span>{project.period}</span>
            </div>
            <h3 className="min-h-14 text-xl leading-7 font-semibold tracking-tight">
                {project.name}
            </h3>
            <p className="mt-2 font-mono text-[11px] leading-6 text-[var(--olive)]">
                {project.role}
            </p>
            <p
                ref={descriptionRef}
                id={descriptionId}
                className={`mt-4 min-h-28 text-sm leading-7 text-[var(--muted-ink)] ${isExpanded ? '' : 'line-clamp-4'}`}
            >
                {project.description}
            </p>
            <div className="mt-2 mb-5 min-h-7">
                {hasOverflow && (
                    <button
                        type="button"
                        aria-expanded={isExpanded}
                        aria-controls={descriptionId}
                        aria-label={`${isExpanded ? 'View less' : 'View more'}: ${project.name}`}
                        onClick={() => setIsExpanded((expanded) => !expanded)}
                        className="text-xs leading-7 font-medium text-[var(--olive)] underline-offset-4 hover:underline"
                    >
                        {isExpanded ? 'View less' : 'View more'}
                    </button>
                )}
            </div>
            <div className="mt-auto flex flex-wrap gap-2">
                {project.stack.map((technology) => (
                    <span key={technology} className="tech-tag">
                        {technology}
                    </span>
                ))}
            </div>
        </article>
    );
}

export function RecentWriting({ posts }: { posts: BlogPost[] }) {
    return (
        <div>
            {posts.slice(0, 3).map((post) => (
                <Link
                    href={blog({ query: { baca: post.id } })}
                    key={post.id}
                    className="writing-row group grid gap-3 border-t border-[var(--line)] py-6 sm:grid-cols-[110px_1fr_auto] sm:items-center"
                >
                    <time className="font-mono text-[10px] text-[var(--muted-ink)]">
                        {post.date}
                    </time>
                    <div>
                        <span className="mb-2 block text-[10px] text-[var(--olive)]">
                            {post.category}
                        </span>
                        <h3 className="text-base leading-7 font-medium transition-colors group-hover:text-[var(--olive)]">
                            {post.title}
                        </h3>
                    </div>
                    <ArrowUpRight className="hidden size-4 text-[var(--muted-ink)] transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5 sm:block" />
                </Link>
            ))}
            <Link href={blog()} className="text-link mt-5 text-xs">
                Buka buku catatan
                <ArrowRight className="size-4" />
            </Link>
        </div>
    );
}
