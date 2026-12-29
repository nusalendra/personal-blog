import { Head } from '@inertiajs/react';
import { useState } from 'react';
import { ProjectCard } from '@/components/portfolio';
import type { PortfolioProject } from '@/lib/portfolio';
import { usePortfolioProfile } from '@/hooks/use-portfolio-profile';

export default function Projects({
    projects,
}: {
    projects: PortfolioProject[];
}) {
    const profile = usePortfolioProfile();
    const categories = [
        'Semua',
        ...new Set(projects.map((project) => project.category)),
    ];
    const [category, setCategory] = useState<string>('Semua');
    const filteredProjects = projects.filter(
        (project) => category === 'Semua' || project.category === category,
    );

    return (
        <>
            <Head title="Projects" />
            <section
                aria-labelledby="projects-title"
                className="mt-8 mb-8 overflow-hidden rounded-xl border border-[var(--line)] bg-white dark:bg-[#191919]"
            >
                <h1 id="projects-title" className="sr-only">
                    Projects
                </h1>
                <img
                    src={profile.banners.projects}
                    alt="Ilustrasi ruang kerja developer dengan laptop, aplikasi web, dan mobile"
                    width={1774}
                    height={887}
                    fetchPriority="high"
                    decoding="async"
                    className="block h-44 w-full object-cover object-center sm:h-auto dark:invert-[0.9]"
                />
            </section>
            <div className="mb-9 flex flex-wrap items-center justify-between gap-4 border-y border-[var(--line)] py-4">
                <div
                    className="flex flex-wrap gap-2"
                    aria-label="Filter proyek"
                >
                    {categories.map((item) => (
                        <button
                            key={item}
                            type="button"
                            onClick={() => setCategory(item)}
                            aria-pressed={item === category}
                            className="filter-button"
                        >
                            {item}
                        </button>
                    ))}
                </div>
                <p
                    aria-live="polite"
                    className="font-mono text-[10px] text-[var(--muted-ink)]"
                >
                    {filteredProjects.length} proyek
                </p>
            </div>
            <div className="grid items-stretch gap-5 sm:grid-cols-2">
                {filteredProjects.map((project) => (
                    <ProjectCard key={project.id} project={project} />
                ))}
            </div>
        </>
    );
}
