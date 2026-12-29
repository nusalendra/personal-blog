import { Head, Link, usePage } from '@inertiajs/react';
import { ArrowDown, ArrowLeft, ArrowUpRight, Search } from 'lucide-react';
import { useState } from 'react';
import { SpeakingGallery } from '@/components/speaking-gallery';
import { usePortfolioProfile } from '@/hooks/use-portfolio-profile';
import type { BlogPost } from '@/lib/portfolio';
import { blog } from '@/routes';

export default function Blog({ posts }: { posts: BlogPost[] }) {
    const profile = usePortfolioProfile();
    const categories = [
        'Semua',
        ...new Set(posts.map((post) => post.category)),
    ];
    const [category, setCategory] = useState('Semua');
    const [search, setSearch] = useState('');
    const { url } = usePage();
    const selectedId = new URL(url, 'http://localhost').searchParams.get(
        'baca',
    );
    const selectedPost = posts.find((post) => post.id === selectedId);
    const filteredPosts = posts.filter(
        (post) =>
            (category === 'Semua' || post.category === category) &&
            `${post.title} ${post.excerpt} ${post.category}`
                .toLocaleLowerCase('id')
                .includes(search.trim().toLocaleLowerCase('id')),
    );

    if (selectedPost) {
        return (
            <article className="mx-auto max-w-3xl pt-12 sm:pt-16">
                <Head title={selectedPost.title} />
                <Link href={blog()} className="text-link mb-12 text-xs">
                    <ArrowLeft className="size-4" />
                    Kembali ke catatan
                </Link>
                <p className="eyebrow mb-6">
                    {selectedPost.category} / {selectedPost.date}
                </p>
                <h1 className="font-serif text-4xl leading-[1.12] tracking-[-0.035em] sm:text-6xl">
                    {selectedPost.title}
                </h1>
                <p className="mt-6 text-lg leading-8 text-[var(--muted-ink)]">
                    {selectedPost.excerpt}
                </p>
                <div className="mt-7 flex items-center gap-3 border-b border-[var(--line)] pb-7 text-xs text-[var(--muted-ink)]">
                    <span className="flex size-8 items-center justify-center rounded-full bg-[var(--wash)] font-serif text-lg text-[var(--olive)]">
                        {profile.name[0]}
                    </span>
                    <span>{profile.name}</span>
                    {selectedPost.isExample && (
                        <span className="ml-auto text-[10px]">
                            TULISAN CONTOH
                        </span>
                    )}
                </div>
                {selectedPost.cover && (
                    <figure className="mt-8">
                        <img
                            src={selectedPost.cover.src}
                            alt={selectedPost.cover.alt}
                            width={selectedPost.cover.width}
                            height={selectedPost.cover.height}
                            fetchPriority="high"
                            decoding="async"
                            className="h-auto w-full rounded-xl border border-[var(--line)]"
                        />
                        <figcaption className="mt-3 text-center text-xs leading-6 text-[var(--muted-ink)]">
                            {selectedPost.cover.caption}
                        </figcaption>
                    </figure>
                )}
                <div className="article-copy flex flex-col gap-6 py-10 text-base leading-[1.95]">
                    {selectedPost.paragraphs.map((paragraph) => (
                        <p key={paragraph}>{paragraph}</p>
                    ))}
                    {selectedPost.sections &&
                        selectedPost.sections.map((section) => (
                            <section
                                key={section.title}
                                className="flex flex-col gap-5 pt-3"
                            >
                                <h2 className="text-2xl leading-snug font-semibold tracking-tight">
                                    {section.title}
                                </h2>
                                {section.paragraphs.map((paragraph) => (
                                    <p key={paragraph}>{paragraph}</p>
                                ))}
                            </section>
                        ))}
                </div>
                {selectedPost.photos && (
                    <section
                        aria-labelledby="article-gallery-title"
                        className="mb-10"
                    >
                        <h2
                            id="article-gallery-title"
                            className="mb-5 text-2xl font-semibold tracking-tight"
                        >
                            Dokumentasi kegiatan
                        </h2>
                        <SpeakingGallery photos={selectedPost.photos} />
                    </section>
                )}
                {selectedPost.sourceUrl && (
                    <p className="mb-8 text-xs leading-6 text-[var(--muted-ink)]">
                        Informasi acara:{' '}
                        <a
                            href={selectedPost.sourceUrl}
                            target="_blank"
                            rel="noopener noreferrer"
                            className="underline underline-offset-4 hover:text-[var(--olive)]"
                        >
                            Pengumuman SurabayaDev di Instagram
                        </a>
                        .
                    </p>
                )}
                <Link
                    href={blog()}
                    className="text-link border-t border-[var(--line)] pt-6 text-xs"
                >
                    <ArrowLeft className="size-4" />
                    Lihat tulisan lainnya
                </Link>
            </article>
        );
    }

    return (
        <>
            <Head title="Blog" />
            <section
                aria-labelledby="blog-title"
                className="mt-8 mb-8 overflow-hidden rounded-xl border border-[var(--line)] bg-white dark:bg-[#191919]"
            >
                <h1 id="blog-title" className="sr-only">
                    Blog
                </h1>
                <img
                    src={profile.banners.blog}
                    alt="Ilustrasi ruang kerja blog dengan laptop, buku, dan lampu meja"
                    width={1774}
                    height={887}
                    fetchPriority="high"
                    decoding="async"
                    className="block h-44 w-full object-cover object-center sm:h-auto dark:invert-[0.9]"
                />
            </section>
            <div className="flex flex-col gap-5 border-y border-[var(--line)] py-4 sm:flex-row sm:items-center sm:justify-between">
                <div
                    className="flex flex-wrap gap-1"
                    aria-label="Filter tulisan"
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
                <label className="flex items-center gap-2 rounded-sm border border-[var(--line)] px-3 py-2.5 text-[var(--muted-ink)]">
                    <Search className="size-3.5" />
                    <input
                        type="search"
                        aria-label="Cari tulisan"
                        placeholder="Cari catatan..."
                        value={search}
                        onChange={(event) => setSearch(event.target.value)}
                        className="w-full bg-transparent text-xs outline-none sm:w-36"
                    />
                </label>
            </div>
            <div
                className="py-5 font-mono text-[10px] text-[var(--muted-ink)]"
                aria-live="polite"
            >
                {filteredPosts.length} catatan ditemukan{' '}
                <ArrowDown className="ml-1 inline size-3" />
            </div>
            <div>
                {filteredPosts.map((post, index) => (
                    <Link
                        key={post.id}
                        href={blog({ query: { baca: post.id } })}
                        className="group flex items-start gap-5 border-b border-[var(--line)] py-7 sm:gap-7 sm:py-8"
                    >
                        <div className="flex min-w-0 flex-1 flex-col gap-5 sm:flex-row sm:items-center sm:gap-7">
                            <div className="min-w-0 flex-1">
                                <div className="mb-3 flex flex-wrap items-center gap-x-3 gap-y-2 font-mono text-[10px] leading-5">
                                    <span className="text-[var(--muted-ink)]">
                                        {post.date}
                                    </span>
                                    <span
                                        aria-hidden="true"
                                        className="size-1 rounded-full bg-[var(--line)]"
                                    />
                                    <span className="text-[var(--olive)]">
                                        {post.category}
                                    </span>
                                    {index === 0 &&
                                        category === 'Semua' &&
                                        !search && (
                                            <span className="rounded-full bg-[var(--wash)] px-2 py-0.5 text-[9px] text-[var(--olive)]">
                                                Terbaru
                                            </span>
                                        )}
                                </div>
                                <h2 className="max-w-3xl font-serif text-xl leading-snug tracking-tight transition-colors group-hover:text-[var(--olive)] sm:text-2xl">
                                    {post.title}
                                </h2>
                                <p className="mt-3 line-clamp-2 max-w-2xl text-sm leading-7 text-[var(--muted-ink)]">
                                    {post.excerpt}
                                </p>
                            </div>
                            {post.cover && (
                                <img
                                    src={post.cover.src}
                                    alt={post.cover.alt}
                                    width={post.cover.width}
                                    height={post.cover.height}
                                    loading="lazy"
                                    decoding="async"
                                    className="aspect-[3/2] w-full shrink-0 rounded-lg border border-[var(--line)] object-cover sm:w-44 lg:w-52"
                                />
                            )}
                        </div>
                        <ArrowUpRight className="mt-1 hidden size-4 shrink-0 text-[var(--muted-ink)] transition-transform group-hover:translate-x-1 group-hover:-translate-y-1 md:block" />
                    </Link>
                ))}
            </div>
            {filteredPosts.length === 0 && (
                <div className="flex flex-col items-center gap-4 border-b border-[var(--line)] px-6 py-20 text-center">
                    <h2 className="font-serif text-2xl">
                        Belum ada catatan yang cocok.
                    </h2>
                    <p className="text-sm text-[var(--muted-ink)]">
                        Coba kata lain atau buka semua kategori.
                    </p>
                    <button
                        type="button"
                        onClick={() => {
                            setSearch('');
                            setCategory('Semua');
                        }}
                        className="text-link mt-2 text-xs"
                    >
                        Tampilkan semua tulisan
                        <ArrowUpRight className="size-4" />
                    </button>
                </div>
            )}
        </>
    );
}
