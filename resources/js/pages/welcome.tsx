import type { BlogPost, Experience } from '@/lib/portfolio';
import { Head, Link } from '@inertiajs/react';
import { ArrowRight, ArrowUpRight, Code2 } from 'lucide-react';
import { usePortfolioProfile } from '@/hooks/use-portfolio-profile';
import { ExperienceCard } from '@/components/experience-card';
import { RecentWriting } from '@/components/portfolio';
import { SocialLinks } from '@/components/social-links';
import { projects, resume } from '@/routes';

export default function Welcome({
    experiences,
    posts,
}: {
    experiences: Experience[];
    posts: BlogPost[];
}) {
    const profile = usePortfolioProfile();
    return (
        <>
            <Head title={`${profile.role}`} />
            <section className="tech-home-hero relative mt-8 grid gap-10 overflow-hidden rounded-xl p-6 sm:p-10 md:grid-cols-[1fr_0.85fr] md:items-center md:gap-8 lg:gap-12 lg:p-12">
                <div className="hero-grid" aria-hidden="true" />
                <div className="relative min-w-0">
                    <p className="mb-6 inline-flex items-center gap-2 rounded-full border border-[#c5e98b]/30 bg-[#c5e98b]/10 px-3 py-1.5 font-mono text-[10px] tracking-wide text-[var(--hero-accent)] uppercase">
                        <span className="size-1.5 rounded-full bg-[var(--hero-accent)]" />{' '}
                        {profile.availability}
                    </p>
                    <h1 className="tech-hero-title">
                        Halo, saya
                        <br />
                        <span>{profile.name}</span>                        
                    </h1>
                    <div className="mt-5 flex flex-wrap items-center gap-x-3 gap-y-2 font-mono text-xs sm:text-sm">
                        <p className="text-[var(--hero-accent)]">
                            &lt;{profile.role} /&gt;
                        </p>
                        <span className="border-l border-[#475356] pl-3 text-[var(--hero-muted)]">
                            {profile.enthusiasm}
                        </span>
                    </div>
                    <p className="mt-6 max-w-lg text-sm leading-8 text-[var(--hero-muted)]">
                        {profile.introduction}
                    </p>
                    <ul
                        aria-label="Skill utama"
                        className="mt-4 flex flex-wrap gap-2"
                    >
                        {profile.skills.map((skill) => (
                            <li
                                key={skill}
                                className="rounded border border-[#3b494d] bg-[#1b2729] px-2.5 py-1.5 font-mono text-[10px] text-[#cfdfb6]"
                            >
                                {skill}
                            </li>
                        ))}
                    </ul>
                    <div className="mt-8 flex flex-wrap items-center gap-3">
                        <Link href={projects()} className="solid-link">
                            Lihat proyek
                            <ArrowUpRight className="size-4" />
                        </Link>
                        <a
                            href={profile.contactUrl}
                            target="_blank"
                            rel="noopener noreferrer"
                            className="hero-secondary-link"
                        >
                            Diskusi proyek
                            <ArrowRight className="size-4" />
                        </a>
                        <SocialLinks variant="hero" />
                    </div>
                </div>
                <figure className="relative min-w-0">
                    <div className="overflow-hidden rounded-lg border border-[#303d42] bg-[#0b1519]">
                        <img
                            src={profile.portrait}
                            alt={`Potret ilustrasi geometris ${profile.name} dengan nuansa hijau`}
                            width={1270}
                            height={1239}
                            fetchPriority="high"
                            decoding="async"
                            className="aspect-[4/5] w-full object-cover object-[65%_center] sm:aspect-square"
                        />
                    </div>
                    <div
                        aria-label="Fokus dan ketersediaan dalam format JSON"
                        className="developer-window absolute bottom-3 left-3 w-[calc(100%-1.5rem)] max-w-[245px] overflow-hidden rounded-md sm:bottom-4 sm:left-4"
                    >
                        <div className="developer-window-bar flex items-center justify-between gap-3 px-3 py-2 font-mono text-[9px] text-[var(--hero-muted)]">
                            <span>developer.json</span>
                            <Code2 className="size-3" aria-hidden="true" />
                        </div>
                        <pre className="px-3 py-3 font-mono text-[9px] leading-5 break-words whitespace-pre-wrap text-[#b9c9c6]">
                            <code>
                                {JSON.stringify(
                                    {
                                        focus: profile.focus,
                                        availability: profile.shortAvailability,
                                    },
                                    null,
                                    2,
                                )}
                            </code>
                        </pre>
                    </div>
                    <figcaption className="sr-only">
                        {profile.fullName}, {profile.role}
                    </figcaption>
                </figure>
            </section>
            <section
                aria-labelledby="experience-title"
                className="pt-12 pb-16 sm:pt-16 sm:pb-20"
            >
                <div className="mb-7 flex flex-wrap items-end justify-between gap-5">
                    <div>
                        <h2
                            id="experience-title"
                            className="text-3xl font-semibold tracking-tight sm:text-4xl"
                        >
                            Experience
                        </h2>
                        <p className="mt-3 max-w-xl text-sm leading-7 text-[var(--muted-ink)]">
                            Pengalaman saya sebagai developer di beberapa
                            perusahaan dan proyek.
                        </p>
                    </div>
                    <a
                        href={resume().url}
                        target="_blank"
                        rel="noopener noreferrer"
                        className="text-link text-xs"
                    >
                        Lihat resume
                        <ArrowUpRight className="size-4" />
                    </a>
                </div>
                <div className="grid items-stretch gap-5 md:grid-cols-2">
                    {experiences.map((experience) => (
                        <ExperienceCard
                            key={experience.id}
                            experience={experience}
                        />
                    ))}
                </div>
            </section>
            <section
                aria-labelledby="home-blog-title"
                className="pb-16 sm:pb-20"
            >
                <div className="mb-7">
                    <h2
                        id="home-blog-title"
                        className="text-3xl font-semibold tracking-tight sm:text-4xl"
                    >
                        Blog
                    </h2>
                    <p className="mt-3 max-w-xl text-sm leading-7 text-[var(--muted-ink)]">
                        Catatan tentang teknologi, pengalaman, dan hal-hal yang
                        saya pelajari.
                    </p>
                </div>
                {posts.length === 0 && (
                    <p className="border-t border-[var(--line)] py-6 text-sm text-[var(--muted-ink)]">
                        Belum ada tulisan yang dipublikasikan.
                    </p>
                )}
                <RecentWriting posts={posts} />
            </section>
        </>
    );
}
