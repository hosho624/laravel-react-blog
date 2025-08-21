import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, useForm, Link } from '@inertiajs/react';
import { FormEvent } from 'react';
import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import PrimaryButton from '@/Components/PrimaryButton';
import TextInput from '@/Components/TextInput';
import { PageProps } from '@/types';
import { PostStatus } from '@/types/enum';
import SecondaryButton from '@/Components/SecondaryButton';

export default function Create({ auth }: PageProps) {
    const { data, setData, post, processing, errors, reset } = useForm({
        title: '',
        body: '',
        tags: '',
        status: PostStatus.DRAFT,
        images: [] as File[],
    });

    const submit = (e: FormEvent) => {
        e.preventDefault();
        post(route('posts.store'), {
            onSuccess: () => reset(),
        });
    };

    const handleImageChange = (e: React.ChangeEvent<HTMLInputElement>) => {
        if (e.target.files) {
            setData('images', Array.from(e.target.files));
        }
    };

    return (
        <AuthenticatedLayout
            user={auth.user}
            header={
                <div className="flex justify-between items-center">
                    <h2 className="font-semibold text-xl text-gray-800 leading-tight">Create New Post</h2>
                    
                </div>
            }
        >
            <Head title="Create Post" />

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
                                    <PrimaryButton disabled={processing}>Save Post</PrimaryButton>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
