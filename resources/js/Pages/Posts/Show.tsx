import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import GuestLayout from '@/Layouts/GuestLayout';
import { Head, Link, useForm } from '@inertiajs/react';
import { PageProps, Post } from '@/types';
import SecondaryButton from '@/Components/SecondaryButton';
import PrimaryButton from '@/Components/PrimaryButton';
import InputLabel from '@/Components/InputLabel';
import Textarea from '@/Components/Textarea';
import InputError from '@/Components/InputError';
import { FormEventHandler } from 'react';

interface ShowPostProps extends PageProps {
    post: Post;
}

export default function Show({ auth, post }: ShowPostProps) {
    const Layout = auth.user ? AuthenticatedLayout : GuestLayout;

    const { data, setData, post: postComment, processing, errors, reset } = useForm({
        body: '',
    });

    const submit: FormEventHandler = (e) => {
        e.preventDefault();
        postComment(route('posts.comments.store', post.id), {
            onSuccess: () => reset(),
        });
    };

    return (
        <Layout user={auth.user} header={
            <div className="flex justify-between items-center">
                <h2 className="font-semibold text-xl text-gray-800 leading-tight">Post Details</h2>
            </div>
        }>
            <Head title={post.title} />

            <div className="py-12">
                <div className="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <div className="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div className="p-6 text-gray-900">
                            <h1 className="text-2xl font-bold mb-4">{post.title}</h1>
                            <div className="text-sm text-gray-500 mb-4">
                                Posted by {post.user.name} on {new Date(post.created_at).toLocaleDateString()}
                            </div>

                            {post.images.length > 0 && (
                                <div className="mb-4 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                    {post.images.map((image) => (
                                        <img
                                            key={image.id}
                                            src={`/storage/${image.path}`}
                                            alt={post.title}
                                            className="w-full h-64 object-cover rounded-md"
                                        />
                                    ))}
                                </div>
                            )}

                            <div className="prose max-w-none mb-4" dangerouslySetInnerHTML={{ __html: post.body }} />

                            <div className="text-sm text-gray-600 mb-4">
                                Tags: {post.tags.map(tag => tag.name).join(', ')}
                            </div>

                            <div className="mt-6 border-t pt-6">
                                <h3 className="text-xl font-bold mb-4">Comments ({post.comments.length})</h3>

                                {/* Comment Form */}
                                {auth.user ? (
                                    <form onSubmit={submit} className="mb-6">
                                        <div className="mb-4">
                                            <InputLabel htmlFor="body" value="Your Comment" />
                                            <Textarea
                                                id="body"
                                                name="body"
                                                value={data.body}
                                                className="mt-1 block w-full"
                                                onChange={(e) => setData('body', e.target.value)}
                                                rows={3}
                                                placeholder="Write a comment..."
                                            />
                                            <InputError message={errors.body} className="mt-2" />
                                        </div>
                                        <PrimaryButton disabled={processing}>Submit Comment</PrimaryButton>
                                    </form>
                                ) : (
                                    <p className="mb-6">
                                        <Link href={route('login')} className="text-indigo-600 hover:text-indigo-900">Log in</Link> to post a comment.
                                    </p>
                                )}

                                {/* Comments List */}
                                <div className="space-y-4">
                                    {post.comments.map(comment => (
                                        <div key={comment.id} className="p-4 bg-gray-50 rounded-lg">
                                            <div className="font-semibold">{comment.user.name}</div>
                                            <div className="text-sm text-gray-500 mb-1">
                                                {new Date(comment.created_at).toLocaleString()}
                                            </div>
                                            <p className="text-gray-800">{comment.body}</p>
                                        </div>
                                    ))}
                                    {post.comments.length === 0 && (
                                        <p>No comments yet. Be the first to comment!</p>
                                    )}
                                </div>
                            </div>

                            <div className="mt-6 border-t pt-6 flex items-center space-x-4">
                                {auth.user && auth.user.id === post.user_id && (
                                    <Link href={route('posts.myPosts')}>
                                        <SecondaryButton>My Posts</SecondaryButton>
                                    </Link>
                                )}
                                <Link
                                    href={route('posts.index')}
                                    className="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                                >
                                    Back to Top
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </Layout>
    );
}
