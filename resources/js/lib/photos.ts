/** Types that every browser can show, and that the server accepts. */
export const PHOTO_TYPES = ['image/jpeg', 'image/png', 'image/webp'];

const MAX_SIDE = 2560;
const SMALL_ENOUGH = 1_500_000;

/**
 * Make a phone photo smaller before it is sent: from 3 to 8 MB down to about
 * 1 MB, still sharp enough to read a label. It saves the technician's mobile
 * data. A photo that the browser cannot open is sent as it is, and the server
 * decides.
 */
export async function shrinkPhoto(file: File): Promise<File> {
    try {
        const image = await createImageBitmap(file, {
            imageOrientation: 'from-image',
        });
        const scale = Math.min(
            1,
            MAX_SIDE / Math.max(image.width, image.height),
        );

        if (file.size <= SMALL_ENOUGH && PHOTO_TYPES.includes(file.type)) {
            return file;
        }

        const canvas = document.createElement('canvas');
        canvas.width = Math.round(image.width * scale);
        canvas.height = Math.round(image.height * scale);
        canvas
            .getContext('2d')
            ?.drawImage(image, 0, 0, canvas.width, canvas.height);
        image.close();

        const blob = await new Promise<Blob | null>((resolve) =>
            canvas.toBlob(resolve, 'image/jpeg', 0.85),
        );

        return blob
            ? new File([blob], 'photo.jpg', { type: 'image/jpeg' })
            : file;
    } catch {
        return file;
    }
}
