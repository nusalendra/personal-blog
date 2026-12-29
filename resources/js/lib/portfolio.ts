export type PortfolioPhoto = {
    src: string;
    alt: string;
    caption: string;
    width: number;
    height: number;
};

export type Experience = {
    id: string;
    title: string;
    company: string;
    logo: string;
    location: string;
    isCurrent: boolean;
    positions: {
        role: string;
        employment: string | null;
        period: string;
        description: string;
        highlights: string[];
    }[];
};

export type PortfolioProfile = {
    name: string;
    fullName: string;
    role: string;
    focus: string;
    availability: string;
    shortAvailability: string;
    enthusiasm: string;
    contactUrl: string;
    contactLabel: string;
    introduction: string;
    skills: string[];
    about: string[];
    education: { institution: string; degree: string; period: string };
    siteName: string;
    footerText: string;
    resumeUrl: string;
    portrait: string;
    banners: { projects: string; blog: string; talks: string };
    socialLinks: {
        label: string;
        href: string;
        icon: 'linkedin' | 'instagram' | 'github';
    }[];
};

export type PortfolioProject = {
    id: string;
    name: string;
    initials: string;
    category: string;
    role: string;
    period: string;
    description: string;
    stack: string[];
    year: string;
    theme: string;
    challenge: string;
    highlights: string[];
};

export type BlogPost = {
    id: string;
    title: string;
    excerpt: string;
    category: string;
    date: string;
    readTime: string;
    isExample: boolean;
    paragraphs: string[];
    cover?: PortfolioPhoto;
    sections?: { title: string; paragraphs: string[] }[];
    photos?: PortfolioPhoto[];
    sourceUrl?: string;
};

export type Talk = {
    id: string;
    title: string;
    event: string;
    format: string;
    date: string;
    dateTime: string;
    location: string;
    paragraphs: string[];
    photos: PortfolioPhoto[];
};
