import { Head, Link } from '@inertiajs/react';
import { Menu, Moon, Sun, X } from 'lucide-react';
import { useState } from 'react';
import type { ReactNode } from 'react';
import { SocialLinks } from '@/components/social-links';
import { useAppearance } from '@/hooks/use-appearance';
import { useCurrentUrl } from '@/hooks/use-current-url';
import { usePortfolioProfile } from '@/hooks/use-portfolio-profile';
import { blog, home, projects, resume, speaks } from '@/routes';

const navigation = [
    { label: 'Home', route: home },
    { label: 'Projects', route: projects },
    { label: 'Talks', route: speaks },
    { label: 'Blog', route: blog },
];

export default function PortfolioLayout({ children }: { children: ReactNode }) {
    const profile = usePortfolioProfile();
    const [menuOpen, setMenuOpen] = useState(false);
    const { isCurrentUrl } = useCurrentUrl();
    const { resolvedAppearance, updateAppearance } = useAppearance();

    return (
        <div className="portfolio-site min-h-screen bg-[var(--paper)] text-[var(--ink)]">
            <Head>
                <title>{`${profile.name} — ${profile.role}`}</title>
                <meta
                    name="description"
                    content={`${profile.fullName}, ${profile.role}. Kumpulan proyek, tulisan, dan catatan tentang membangun website dan aplikasi web.`}
                    head-key="description"
                />
            </Head>
            <a href="#main-content" className="skip-link">
                Langsung ke konten
            </a>
            <header className="site-header mx-auto max-w-[1160px] px-6 sm:px-10">
                <div className="flex min-h-24 items-center justify-between gap-6 border-b border-[var(--line)]">
                    <Link
                        href={home()}
                        aria-label={`${profile.name}, halaman utama`}
                        className="inline-flex rounded-sm transition-opacity hover:opacity-75"
                    >
                        <img
                            src="/images/nusalendra-logo.svg?v=2"
                            alt=""
                            width={44}
                            height={44}
                            className="size-11 shrink-0 dark:brightness-0 dark:invert"
                        />
                    </Link>
                    <nav
                        aria-label="Navigasi utama"
                        className="hidden items-center gap-8 md:flex"
                    >
                        {navigation.map(({ label, route }) => (
                            <Link
                                key={label}
                                href={route()}
                                prefetch
                                aria-current={
                                    isCurrentUrl(route()) ? 'page' : undefined
                                }
                                className="nav-link py-3 text-sm"
                            >
                                {label}
                            </Link>
                        ))}
                        <a
                            href={resume().url}
                            target="_blank"
                            rel="noopener noreferrer"
                            className="nav-link py-3 text-sm"
                        >
                            Resume
                        </a>
                    </nav>
                    <div className="flex items-center gap-2">
                        <button
                            type="button"
                            onClick={() =>
                                updateAppearance(
                                    resolvedAppearance === 'dark'
                                        ? 'light'
                                        : 'dark',
                                )
                            }
                            aria-label={
                                resolvedAppearance === 'dark'
                                    ? 'Aktifkan mode terang'
                                    : 'Aktifkan mode gelap'
                            }
                            className="icon-button inline-flex"
                        >
                            {resolvedAppearance === 'dark' ? (
                                <Sun className="size-[18px]" />
                            ) : (
                                <Moon className="size-[18px]" />
                            )}
                        </button>
                        <button
                            type="button"
                            className="icon-button inline-flex md:hidden"
                            aria-label={menuOpen ? 'Tutup menu' : 'Buka menu'}
                            aria-expanded={menuOpen}
                            aria-controls="mobile-navigation"
                            onClick={() => setMenuOpen(!menuOpen)}
                        >
                            {menuOpen ? (
                                <X className="size-5" />
                            ) : (
                                <Menu className="size-5" />
                            )}
                        </button>
                    </div>
                </div>
                {menuOpen && (
                    <nav
                        id="mobile-navigation"
                        aria-label="Navigasi mobile"
                        className="grid gap-1 border-b border-[var(--line)] py-4 md:hidden"
                    >
                        {navigation.map(({ label, route }) => (
                            <Link
                                key={label}
                                href={route()}
                                onClick={() => setMenuOpen(false)}
                                aria-current={
                                    isCurrentUrl(route()) ? 'page' : undefined
                                }
                                className="nav-link rounded-sm px-3 py-3 text-sm"
                            >
                                {label}
                            </Link>
                        ))}
                        <a
                            href={resume().url}
                            target="_blank"
                            rel="noopener noreferrer"
                            onClick={() => setMenuOpen(false)}
                            className="nav-link rounded-sm px-3 py-3 text-sm"
                        >
                            Resume
                        </a>
                    </nav>
                )}
            </header>
            <main
                id="main-content"
                tabIndex={-1}
                className="mx-auto max-w-[1160px] px-6 outline-none sm:px-10"
            >
                {children}
            </main>
            <footer className="site-footer mx-auto max-w-[1160px] px-6 pt-12 sm:px-10">
                <div className="flex flex-col gap-4 border-t border-[var(--line)] py-7 md:flex-row md:items-center md:gap-5">
                    <Link
                        href={home()}
                        className="text-base font-semibold tracking-tight"
                    >
                        {profile.siteName}
                    </Link>
                    <p className="text-xs leading-6 text-[var(--muted-ink)] md:border-l md:border-[var(--line)] md:pl-5">
                        © {new Date().getFullYear()} Portfolio by Nusalendra
                    </p>
                    <SocialLinks />
                </div>
            </footer>
        </div>
    );
}
