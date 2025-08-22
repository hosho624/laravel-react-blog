import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link, router } from '@inertiajs/react';
import { PageProps, Post } from '@/types';
import { PostStatus } from '@/types/enum';
import { useState, FormEvent } from 'react';

interface MyPostsProps extends PageProps {
    posts: {
        data: Post[];
        links: any[];
        current_page: number;
        last_page: number;
        from: number;
        to: number;
        total: number;
    };
    filterStatus: PostStatus | null;
}

export default function MyPosts({ auth, posts, filterStatus }: MyPostsProps) {
    const [statusFilter, setStatusFilter] = useState<PostStatus | ''>(filterStatus !== null ? filterStatus : '');

    const handleFilterChange = (e: React.ChangeEvent<HTMLSelectElement>) => {
        const newStatus = e.target.value === '' ? null : parseInt(e.target.value) as PostStatus;
        setStatusFilter(e.target.value === '' ? '' : parseInt(e.target.value) as PostStatus);

        const params: { status?: PostStatus } = {};
        if (newStatus !== null) {
            params.status = newStatus;
        }
        router.get(route('posts.myPosts'), params, { preserveState: true });
    };

    const handleDelete = (postId: number) => {
        if (confirm('この投稿を削除してもよろしいですか？')) {
            router.delete(route('posts.destroy', postId));
        }
    };

    const getStatusText = (status: PostStatus) => {
        switch (status) {
            case PostStatus.DRAFT:
                return 'Draft';
            case PostStatus.PUBLISHED:
                return 'Published';
            case PostStatus.ARCHIVED:
                return 'Archived';
            default:
                return '';
        }
    };

    return (
        <AuthenticatedLayout
            user={auth.user}
            header={
                <h2 className="font-semibold text-xl text-gray-800 leading-tight">マイ投稿</h2>
            }
        >
            <Head title="マイ投稿" />

            <div className="py-12">
                <div className="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <div className="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div className="p-6 text-gray-900">
                            <div className="flex justify-between items-center mb-6">
                                <Link
                                    href={route('posts.create')}
                                    className="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500 focus:bg-green-500 active:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150"
                                >
                                    新規投稿作成
                                </Link>
                                <select
                                    value={statusFilter}
                                    onChange={handleFilterChange}
                                    className="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                >
                                    <option value="">全てのステータス</option>
                                    <option value={PostStatus.DRAFT}>下書き</option>
                                    <option value={PostStatus.PUBLISHED}>公開済み</option>
                                    <option value={PostStatus.ARCHIVED}>アーカイブ済み</option>
                                </select>
                            </div>

                            {posts.data.length > 0 ? (
                                <div className="overflow-x-auto">
                                    <table className="min-w-full divide-y divide-gray-200">
                                        <thead className="bg-gray-50">
                                            <tr>
                                                <th scope="col" className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">画像</th>
                                                <th scope="col" className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">タイトル</th>
                                                <th scope="col" className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ステータス</th>
                                                <th scope="col" className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">タグ</th>
                                                <th scope="col" className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">操作</th>
                                            </tr>
                                        </thead>
                                        <tbody className="bg-white divide-y divide-gray-200">
                                            {posts.data.map((post) => (
                                                <tr key={post.id}>
                                                    <td className="px-6 py-4 whitespace-nowrap">
                                                        {post.images && post.images.length > 0 ? (
                                                            <img src={post.images[0].path} alt="Post Image" className="h-10 w-10 object-cover rounded-full" />
                                                        ) : (
                                                            <span className="text-gray-400">画像なし</span>
                                                        )}
                                                    </td>
                                                    <td className="px-6 py-4 whitespace-nowrap">
                                                        <Link href={route('posts.show', post.id)} className="text-sm font-medium text-blue-600 hover:text-blue-900">
                                                            {post.title}
                                                        </Link>
                                                    </td>
                                                    <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                        {getStatusText(post.status)}
                                                    </td>
                                                    <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                        {post.tags.map(tag => tag.name).join(', ')}
                                                    </td>
                                                    <td className="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                        <Link
                                                            href={route('posts.edit', post.id)}
                                                            className="text-indigo-600 hover:text-indigo-900 mr-4"
                                                        >
                                                            編集
                                                        </Link>
                                                        <button
                                                            onClick={() => handleDelete(post.id)}
                                                            className="text-red-600 hover:text-red-900"
                                                        >
                                                            削除
                                                        </button>
                                                    </td>
                                                </tr>
                                            ))}
                                        </tbody>
                                    </table>
                                </div>
                            ) : (
                                <p className="text-gray-600">投稿はありません。</p>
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
        </AuthenticatedLayout>
    );
}
