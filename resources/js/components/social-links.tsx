import { Github, Instagram, Linkedin } from 'lucide-react';
import { usePortfolioProfile } from '@/hooks/use-portfolio-profile';
import { cn } from '@/lib/utils';

const socialIcons = {
    linkedin: Linkedin,
    instagram: Instagram,
    github: Github,
};

export function SocialLinks({
    variant = 'footer',
}: {
    variant?: 'footer' | 'hero';
}) {
    const profile = usePortfolioProfile();

    return (
        <nav
            aria-label="Media sosial"
            className={cn(
                'flex items-center',
                variant === 'hero'
                    ? 'w-full sm:ml-1 sm:w-auto'
                    : 'gap-2 md:ml-auto',
            )}
        >
            {profile.socialLinks.map(({ label, href, icon }) => {
                const Icon = socialIcons[icon];

                return (
                    <a
                        key={label}
                        href={href}
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label={`${label} ${profile.name}`}
                        title={label}
                        className={cn(
                            'inline-flex size-10 items-center justify-center rounded-md transition-colors',
                            variant === 'hero'
                                ? 'text-[var(--hero-muted)] hover:text-[var(--hero-accent)]'
                                : 'text-[var(--muted-ink)] hover:text-[var(--olive)]',
                        )}
                    >
                        <Icon className="size-4" aria-hidden="true" />
                    </a>
                );
            })}
        </nav>
    );
}
