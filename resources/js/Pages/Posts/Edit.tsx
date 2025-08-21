import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, useForm, Link } from '@inertiajs/react';
import { FormEvent, useEffect, useState } from 'react';
import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import PrimaryButton from '@/Components/PrimaryButton';
import TextInput from '@/Components/TextInput';
import { PageProps, Post } from '@/types';
import { PostStatus } from '@/types/enum';
import DangerButton from '@/Components/DangerButton';
import SecondaryButton from '@/Components/SecondaryButton';



interface EditPostProps extends PageProps {
    post: Post;
}

export default function Edit({ auth, post }: EditPostProps) {
    const { data, setData, post: inertiaPost, processing, errors, reset } = useForm({
        title: post.title,
        body: post.body,
        tags: post.tags.map(tag => tag.name).join(','),
        status: post.status,
        images: [] as File[],
        existing_image_ids: post.images.map(image => image.id),
        _method: 'patch',
    });

    const [previewImages, setPreviewImages] = useState<string[]>(post.images.map(image => `/storage/${image.path}`));

    useEffect(() => {
        setPreviewImages(post.images.map(image => `/storage/${image.path}`));
        setData({
            title: post.title,
            body: post.body,
            tags: post.tags.map(tag => tag.name).join(','),
            status: post.status,
            images: [] as File[],
            existing_image_ids: post.images.map(image => image.id),
            _method: 'patch',
        });
    }, [post]);

    const submit = (e: FormEvent) => {
        e.preventDefault();
        inertiaPost(route('posts.update', post.id));
    };

    const handleImageChange = (e: React.ChangeEvent<HTMLInputElement>) => {
        if (e.target.files) {
            const newImages = Array.from(e.target.files);
            setData('images', newImages);

            const newImagePreviews = newImages.map(file => URL.createObjectURL(file));
            setPreviewImages(prev => [...prev, ...newImagePreviews]);
        }
    };

    const handleRemoveImage = (imageId: number, imagePath: string) => {
        setData('existing_image_ids', data.existing_image_ids.filter(id => id !== imageId));
        setPreviewImages(prev => prev.filter(path => path !== imagePath));
    };

    return (
        <AuthenticatedLayout
            user={auth.user}
            header={
                <div className="flex justify-between items-center">
                    <h2 className="font-semibold text-xl text-gray-800 leading-tight">Edit Post</h2>
                    
                </div>
            }
        >
            <Head title="Edit Post" />

            <div className="py-12">
                <div className="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <div className="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div className="p-6 text-gray-900">
                            <form onSubmit={submit} className="mt-6 space-y-6">
                                <div>
                                    <InputLabel htmlFor="title" value="Title" />
                                    <TextInput
                                        id="title"
                                        type="text"
                                        name="title"
                                        value={data.title}
                                        className="mt-1 block w-full"
                                        autoComplete="title"
                                        isFocused={true}
                                        onChange={(e) => setData('title', e.target.value)}
                                        required
                                    />
                                    <InputError message={errors.title} className="mt-2" />
                                </div>

                                <div>
                                    <InputLabel htmlFor="body" value="Body" />
                                    <textarea
                                        id="body"
                                        name="body"
                                        value={data.body}
                                        className="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                        onChange={(e) => setData('body', e.target.value)}
                                        required
                                    ></textarea>
                                    <InputError message={errors.body} className="mt-2" />
                                </div>

                                <div>
                                    <InputLabel htmlFor="tags" value="Tags (comma-separated)" />
                                    <TextInput
                                        id="tags"
                                        type="text"
                                        name="tags"
                                        value={data.tags}
                                        className="mt-1 block w-full"
                                        onChange={(e) => setData('tags', e.target.value)}
                                    />
                                    <InputError message={errors.tags} className="mt-2" />
                                </div>

                                <div>
                                    <InputLabel htmlFor="images" value="Images" />
                                    <input
                                        id="images"
                                        type="file"
                                        name="images[]"
                                        multiple
                                        className="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-violet-50 file:text-violet-700 hover:file:bg-violet-100"
                                        onChange={handleImageChange}
                                    />
                                    <InputError message={errors.images} className="mt-2" />

                                    {previewImages.length > 0 && (
                                        <div className="mt-4 grid grid-cols-2 md:grid-cols-3 gap-4">
                                            {post.images.map((image) => (
                                                <div key={image.id} className="relative">
                                                    <img
                                                        src={image.path}
                                                        alt="Preview"
                                                        className="w-full h-32 object-cover rounded-md"
                                                    />
                                                    <DangerButton
                                                        type="button"
                                                        onClick={() => handleRemoveImage(image.id, `/storage/${image.path}`)}
                                                        className="absolute top-1 right-1 p-1 rounded-full"
                                                    >
                                                        X
                                                    </DangerButton>
                                                </div>
                                            ))}
                                            {data.images.map((image, index) => (
                                                <div key={index} className="relative">
                                                    <img
                                                        src={URL.createObjectURL(image)}
                                                        alt="Preview"
                                                        className="w-full h-32 object-cover rounded-md"
                                                    />
                                                    {/* No remove button for newly added images before saving */}
                                                </div>
                                            ))}
                                        </div>
                                    )}
                                </div>

                                <div>
                                    <InputLabel htmlFor="status" value="Status" />
                                    <select
                                        id="status"
                                        name="status"
                                        value={data.status}
                                        className="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                        onChange={(e) => setData('status', parseInt(e.target.value) as PostStatus)}
                                        required
                                    >
                                        <option value={PostStatus.DRAFT}>Draft</option>
                                        <option value={PostStatus.PUBLISHED}>Published</option>
                                        <option value={PostStatus.ARCHIVED}>Archived</option>
                                    </select>
                                    <InputError message={errors.status} className="mt-2" />
                                </div>

                                <div className="flex items-center gap-4">
                                    <Link href={route('posts.myPosts')}>
                                        <SecondaryButton>My Posts</SecondaryButton>
                                    </Link>
                                    <PrimaryButton disabled={processing}>Update Post</PrimaryButton>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
