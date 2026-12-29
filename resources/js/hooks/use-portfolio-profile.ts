import { usePage } from '@inertiajs/react';
import type { PortfolioProfile } from '@/lib/portfolio';

export function usePortfolioProfile(): PortfolioProfile {
    return usePage<{ portfolioProfile: PortfolioProfile }>().props
        .portfolioProfile;
}
