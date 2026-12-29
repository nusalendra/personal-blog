import type { Experience } from '@/lib/portfolio';
import { Head, Link } from '@inertiajs/react';
import { ArrowUpRight, MapPin, Printer } from 'lucide-react';
import { PageHeading } from '@/components/portfolio';
import { usePortfolioProfile } from '@/hooks/use-portfolio-profile';
import { cn } from '@/lib/utils';
import { projects } from '@/routes';

export default function Resume({
    experiences = [],
}: {
    experiences?: Experience[];
}) {
    const profile = usePortfolioProfile();
    return (
        <div className="resume-page">
            <Head title="Resume" />
            <PageHeading
                number=""
                label="RESUME"
                title={
                    <>
                        Sedikit lebih
                        <br />
                        <em className="text-[var(--olive)]">dekat.</em>
                    </>
                }
                description="Latar belakang, keterampilan, dan cara saya bekerja. Ringkasan singkat tentang orang di balik kode dan catatan di website ini."
            />
            <div className="resume-sheet grid gap-10 border-t border-[var(--line)] pt-10 md:grid-cols-[220px_1fr] md:gap-16">
                <aside className="flex flex-col items-start gap-6">
                    <div className="flex size-20 items-center justify-center bg-[var(--wash)] font-serif text-5xl text-[var(--olive)]">
                        {profile.name[0]}
                        <span className="text-3xl">.</span>
                    </div>
                    <div>
                        <h2 className="font-serif text-3xl tracking-tight">
                            {profile.name}
                        </h2>
                        <p className="mt-2 text-sm text-[var(--muted-ink)]">
                            {profile.role}
                        </p>
                        <p className="mt-3 text-xs leading-6 text-[var(--muted-ink)]">
                            {profile.fullName}
                        </p>
                    </div>
                    <a
                        className="text-link text-xs break-all"
                        href={profile.contactUrl}
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        {profile.contactLabel}
                        <ArrowUpRight className="size-3" />
                    </a>
                    <button
                        type="button"
                        onClick={() => window.print()}
                        className="solid-link resume-print mt-2"
                    >
                        <Printer className="size-4" />
                        Cetak / simpan PDF
                    </button>
                </aside>
                <div className="flex flex-col gap-10">
                    <section>
                        <h2 className="eyebrow mb-5">TENTANG SAYA</h2>
                        <p className="font-serif text-2xl leading-relaxed tracking-tight">
                            Software engineer dengan pengalaman 2 tahun.
                        </p>
                        <div className="mt-5 flex flex-col gap-3">
                            {profile.about.map((paragraph) => (
                                <p
                                    key={paragraph}
                                    className="text-sm leading-8 text-[var(--muted-ink)]"
                                >
                                    {paragraph}
                                </p>
                            ))}
                        </div>
                    </section>
                    <section className="border-t border-[var(--line)] pt-8">
                        <h2 className="eyebrow mb-6">SKILL UTAMA</h2>
                        <ul className="flex flex-wrap gap-2">
                            {profile.skills.map((skill) => (
                                <li
                                    key={skill}
                                    className="rounded border border-[var(--line)] bg-[var(--wash)] px-3 py-2 font-mono text-xs"
                                >
                                    {skill}
                                </li>
                            ))}
                        </ul>
                    </section>
                    <section className="border-t border-[var(--line)] pt-8">
                        <h2 className="eyebrow mb-6">PENGALAMAN</h2>
                        <div className="flex flex-col gap-7">
                            {experiences.map((experience) => (
                                <div
                                    key={experience.id}
                                    className="border-l-2 border-[var(--olive)]/40 py-1 pl-5"
                                >
                                    <div className="flex items-start gap-3">
                                        <span
                                            aria-hidden="true"
                                            className="flex size-11 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-[var(--line)] bg-white"
                                        >
                                            <img
                                                src={experience.logo}
                                                alt=""
                                                width={44}
                                                height={44}
                                                loading="lazy"
                                                decoding="async"
                                                className={cn(
                                                    'size-full object-contain',
                                                    experience.id ===
                                                        'sushi-key' && 'p-1',
                                                )}
                                            />
                                        </span>
                                        <div className="min-w-0">
                                            <h3 className="text-base font-medium">
                                                {experience.title}
                                            </h3>
                                            <p className="mt-1 text-xs leading-6 text-[var(--muted-ink)]">
                                                {experience.company}
                                            </p>
                                            <p className="mt-1 flex items-start gap-1.5 text-[10px] leading-5 text-[var(--muted-ink)]">
                                                <MapPin
                                                    className="mt-1 size-3 shrink-0"
                                                    aria-hidden="true"
                                                />
                                                <span>
                                                    {experience.location}
                                                </span>
                                            </p>
                                        </div>
                                    </div>
                                    <div className="mt-4 flex flex-col gap-5">
                                        {experience.positions.map(
                                            (position) => (
                                                <div
                                                    key={`${position.role}-${position.period}`}
                                                >
                                                    <h4 className="text-sm font-medium">
                                                        {position.role}
                                                    </h4>
                                                    <p className="mt-1 font-mono text-[10px] leading-6 text-[var(--olive)]">
                                                        {position.period}
                                                        {position.employment &&
                                                            ` · ${position.employment}`}
                                                    </p>
                                                    <p className="mt-2 text-sm leading-7 text-[var(--muted-ink)]">
                                                        {position.description}
                                                    </p>
                                                    {position.highlights
                                                        .length > 0 && (
                                                        <ul className="mt-3 flex list-disc flex-col gap-2 pl-4 text-xs leading-6 text-[var(--muted-ink)]">
                                                            {position.highlights.map(
                                                                (highlight) => (
                                                                    <li
                                                                        key={
                                                                            highlight
                                                                        }
                                                                    >
                                                                        {
                                                                            highlight
                                                                        }
                                                                    </li>
                                                                ),
                                                            )}
                                                        </ul>
                                                    )}
                                                </div>
                                            ),
                                        )}
                                    </div>
                                </div>
                            ))}
                        </div>
                    </section>
                    <section className="border-t border-[var(--line)] pt-8">
                        <h2 className="eyebrow mb-6">PENDIDIKAN</h2>
                        <h3 className="text-base font-medium">
                            {profile.education.institution}
                        </h3>
                        <p className="mt-2 text-sm leading-7 text-[var(--muted-ink)]">
                            {profile.education.degree} ·{' '}
                            {profile.education.period}
                        </p>
                    </section>
                    <Link
                        href={projects()}
                        className="text-link resume-project-link self-start text-xs"
                    >
                        Lihat penerapannya dalam proyek
                        <ArrowUpRight className="size-4" />
                    </Link>
                </div>
            </div>
        </div>
    );
}
