import { useState, FormEvent } from 'react';
import { Head, Link, router } from '@inertiajs/react';
import { PageProps } from '@/types';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import GuestLayout from '@/Layouts/GuestLayout';

interface Post {
    id: number;
    user_id: number;
    title: string;
    body: string;
    status: number;
    created_at: string;
    updated_at: string;
    deleted_at: string | null;
    user: {
        id: number;
        name: string;
    };
    tags: Tag[];
    images: PostImage[];
}

interface Tag {
    id: number;
    name: string;
}

interface PostImage {
    id: number;
    post_id: number;
    path: string;
}

interface WelcomeProps extends PageProps {
    posts: {
        data: Post[];
        links: any[];
        current_page: number;
        last_page: number;
        from: number;
        to: number;
        total: number;
    };
    search: string;
    canLogin: boolean;
    canRegister: boolean;
}

export default function Welcome({ auth, posts, search, canLogin, canRegister }: WelcomeProps) {
    const [searchTerm, setSearchTerm] = useState(search || '');

    const handleSearch = (e: FormEvent) => {
        e.preventDefault();
        router.get(route('posts.index'), { search: searchTerm }, { preserveState: true });
    };

    const Layout = auth.user ? AuthenticatedLayout : GuestLayout;
    const layoutProps = auth.user ? { user: auth.user } : { canLogin, canRegister };

    return (
        <Layout {...layoutProps} header={
            <h2 className="font-semibold text-xl text-gray-800 leading-tight">Public Posts</h2>
        }>
            <Head title="Public Posts" />

            <div className="py-12">
                <div className="w-full px-4 sm:px-6 lg:px-0">
                    <div className="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div className="p-6 text-gray-900">
                            <form onSubmit={handleSearch} className="mb-6 flex items-center space-x-4">
                                <input
                                    type="text"
                                    value={searchTerm}
                                    onChange={(e) => setSearchTerm(e.target.value)}
                                    placeholder="Search by title or tag..."
                                    className="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm flex-grow"
                                />
                                <button
                                    type="submit"
                                    className="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                                >
                                    Search
                                </button>
                            </form>

                            {posts.data.length > 0 ? (
                                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                    {posts.data.map((post) => (
                                        <div key={post.id} className="border rounded-lg p-4 shadow-sm">
                                            <Link href={route('posts.show', post.id)}>
                                                <h3 className="text-lg font-semibold text-gray-800 hover:text-blue-600">
                                                    {post.title}
                                                </h3>
                                            </Link>
                                            {post.images.length > 0 && (
                                                <div className="mt-2">
                                                    <img
                                                        src={post.images[0].path}
                                                        alt={post.title}
                                                        className="w-full h-48 object-cover rounded-md"
                                                    />
                                                </div>
                                            )}
                                            <p className="mt-2 text-gray-600 text-sm line-clamp-3">
                                                {post.body}
                                            </p>
                                            <div className="mt-2 text-sm text-gray-500">
                                                Tags: {post.tags.map(tag => tag.name).join(', ')}
                                            </div>
                                            <div className="mt-2 text-xs text-gray-400">
                                                Posted by {post.user.name} on {new Date(post.created_at).toLocaleDateString()}
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            ) : (
                                <p className="text-gray-600">No public posts found.</p>
                            )}

                            {/* Pagination */}
                            {posts.links.length > 3 && (
                                <div className="flex justify-center mt-6">
                                    <nav className="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                                        {posts.links.map((link, index) => (
                                            <Link
                                                key={index}
                                                href={link.url || '#'}
                                                className={`relative inline-flex items-center px-4 py-2 border text-sm font-medium ${link.active ? 'z-10 bg-indigo-50 border-indigo-500 text-indigo-600' : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50'} ${link.url ? '' : 'cursor-not-allowed opacity-50'}`}
                                                dangerouslySetInnerHTML={{ __html: link.label }}
                                            />
                                        ))}
                                    </nav>
                                </div>
                            )}
                        </div>
                    </div>
                </div>
            </div>
        </Layout>
    );
}