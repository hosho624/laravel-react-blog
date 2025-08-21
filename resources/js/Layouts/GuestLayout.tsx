import ApplicationLogo from '@/Components/ApplicationLogo';
import { Link } from '@inertiajs/react';
import { PropsWithChildren, ReactNode } from 'react';

export default function Guest({ children, header, canLogin, canRegister }: PropsWithChildren<{ header?: ReactNode, canLogin?: boolean, canRegister?: boolean }>) {
    return (
        <div className="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
            <div className="flex items-center justify-between w-full max-w-7xl px-4 sm:px-6 lg:px-8">
                <div className="flex items-center">
                    <Link href="/">
                        <ApplicationLogo className="w-20 h-20 fill-current text-gray-500" />
                    </Link>
                    {header && (
                        <div className="ml-4">
                            {header}
                        </div>
                    )}
                </div>
                <div className="flex space-x-4">
                    {canLogin && (
                        <Link
                            href={route('login')}
                            className="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500"
                        >
                            Log in
                        </Link>
                    )}
                    {canRegister && (
                        <Link
                            href={route('register')}
                            className="ml-4 font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500"
                        >
                            Register
                        </Link>
                    )}
                </div>
            </div>

            <div>
                {children}
            </div>
        </div>
    );
}
