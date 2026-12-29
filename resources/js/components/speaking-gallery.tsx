import { Expand } from 'lucide-react';
import { useState } from 'react';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { cn } from '@/lib/utils';

type SpeakingPhoto = {
    src: string;
    alt: string;
    caption: string;
    width: number;
    height: number;
};

export function SpeakingGallery({
    photos,
}: {
    photos: readonly SpeakingPhoto[];
}) {
    const [selectedIndex, setSelectedIndex] = useState(0);
    const selectedPhoto = photos[selectedIndex];

    return (
        <div className="min-w-0">
            <Dialog>
                <DialogTrigger asChild>
                    <button
                        type="button"
                        aria-label={`Perbesar foto: ${selectedPhoto.caption}`}
                        className="group relative block w-full overflow-hidden rounded-lg bg-[#171b1c]"
                    >
                        <img
                            src={selectedPhoto.src}
                            alt={selectedPhoto.alt}
                            width={selectedPhoto.width}
                            height={selectedPhoto.height}
                            loading="lazy"
                            decoding="async"
                            className={cn(
                                'w-full object-contain',
                                photos[0].width > photos[0].height
                                    ? 'aspect-[4/3]'
                                    : 'aspect-[3/4]',
                            )}
                        />
                        <span className="absolute right-3 bottom-3 inline-flex items-center gap-2 rounded-md bg-black/65 px-3 py-2 text-[10px] text-white group-hover:bg-black/85">
                            <Expand className="size-3" aria-hidden="true" />
                            Perbesar
                        </span>
                    </button>
                </DialogTrigger>
                <DialogContent className="max-h-[95dvh] gap-3 border-white/15 bg-[#171b1c] p-4 text-white sm:max-w-3xl [&>button]:rounded-full [&>button]:bg-black/75 [&>button]:p-2 [&>button]:text-white [&>button]:opacity-100">
                    <DialogTitle className="sr-only">
                        Dokumentasi kegiatan
                    </DialogTitle>
                    <img
                        src={selectedPhoto.src}
                        alt={selectedPhoto.alt}
                        width={selectedPhoto.width}
                        height={selectedPhoto.height}
                        className="max-h-[78dvh] w-full object-contain"
                    />
                    <DialogDescription className="text-center text-xs leading-6 text-white/80">
                        {selectedPhoto.caption}
                    </DialogDescription>
                </DialogContent>
            </Dialog>
            <div
                className="mt-3 flex flex-wrap items-center gap-3"
                aria-label="Pilih foto kegiatan"
            >
                {photos.map((photo, index) => (
                    <button
                        key={photo.src}
                        type="button"
                        aria-label={`Tampilkan foto ${index + 1}: ${photo.caption}`}
                        aria-pressed={selectedIndex === index}
                        onClick={() => setSelectedIndex(index)}
                        className={cn(
                            'shrink-0 overflow-hidden rounded-md border-2 p-0.5',
                            selectedIndex === index
                                ? 'border-[var(--olive)]'
                                : 'border-transparent opacity-60 hover:opacity-100',
                        )}
                    >
                        <img
                            src={photo.src}
                            alt=""
                            width={photo.width}
                            height={photo.height}
                            loading="lazy"
                            className="h-14 w-11 rounded-sm object-cover"
                        />
                    </button>
                ))}
                <p
                    className="ml-auto w-full text-right text-[10px] leading-5 text-[var(--muted-ink)] sm:w-auto"
                    aria-live="polite"
                >
                    {selectedPhoto.caption}
                    <span className="block font-mono">
                        {selectedIndex + 1} / {photos.length}
                    </span>
                </p>
            </div>
        </div>
    );
}
