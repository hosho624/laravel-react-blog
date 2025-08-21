import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import GuestLayout from '@/Layouts/GuestLayout';
import { Head, Link } from '@inertiajs/react';
import { PageProps, Post, PostStatus } from '@/types';
import SecondaryButton from '@/Components/SecondaryButton';



interface ShowPostProps extends PageProps {
    post: Post;
}

export default function Show({ auth, post }: ShowPostProps) {
    const Layout = auth.user ? AuthenticatedLayout : GuestLayout;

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
                                            src={image.path}
                                            alt={post.title}
                                            className="w-full h-64 object-cover rounded-md"
                                        />
                                    ))}
                                </div>
                            )}

                            <div className="prose mb-4">
                                <p>{post.body}</p>
                            </div>

                            <div className="text-sm text-gray-600 mb-4">
                                Tags: {post.tags.map(tag => tag.name).join(', ')}
                            </div>

                            {auth.user && (
                                <div className="mt-6">
                                    {/* Add comment form here later */}
                                    <p>Comment section (to be implemented)</p>
                                </div>
                            )}

                            <div className="mt-6">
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
