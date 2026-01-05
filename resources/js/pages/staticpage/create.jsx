import GlobalForm from '@/components/GlobalForm';
import AppLayout from '@/layouts/app-layout.jsx';
import { Head, usePage } from '@inertiajs/react';
import { getStaticPageFields } from './fields';

export default function StaticPageCreate() {
    const { pageOptions = [] } = usePage().props;
    const breadcrumbs = [
        { title: 'Static Pages', href: '/static-page' },
        { title: 'Create', href: '/static-page/create' },
    ];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Create Static Page" />
            <div className="py-12">
                <div className="mx-auto max-w-7xl sm:px-6 lg:px-8">
                    <GlobalForm
                        title="Create Static Page"
                        description="Add a legal or informational page for the storefront."
                        initialData={{
                            title: '',
                            slug: '',
                            summary: '',
                            content: '',
                            is_active: true,
                            meta_title: '',
                            meta_description: '',
                            meta_keywords: '',
                            canonical_url: '',
                            robots: 'index, follow',
                            og_title: '',
                            og_description: '',
                            og_type: 'website',
                            og_url: '',
                            og_image: '',
                            og_image_url: '',
                            og_image_alt: '',
                            og_site_name: '',
                            twitter_card: 'summary_large_image',
                            twitter_title: '',
                            twitter_description: '',
                            twitter_image: '',
                            twitter_image_url: '',
                            twitter_site: '',
                            twitter_creator: '',
                            schema_markup: '',
                        }}
                        fields={getStaticPageFields(pageOptions)}
                        submitUrl={route('static-page.store')}
                        submitLabel="Save Page"
                        cancelUrl={route('static-page.index')}
                        successMessage="Static page created successfully."
                    />
                </div>
            </div>
        </AppLayout>
    );
}

