import GlobalForm from '@/components/GlobalForm';
import AppLayout from '@/layouts/app-layout.jsx';
import { Head, usePage } from '@inertiajs/react';
import { getStaticPageFields } from './fields';

export default function StaticPageEdit({ page }) {
    const { pageOptions = [] } = usePage().props;
    const breadcrumbs = [
        { title: 'Static Pages', href: '/static-page' },
        { title: 'Edit', href: `/static-page/${page.id}/edit` },
    ];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title={`Edit ${page.title}`} />
            <div className="py-12">
                <div className="mx-auto max-w-7xl sm:px-6 lg:px-8">
                    <GlobalForm
                        title={`Edit ${page.title}`}
                        description="Update the content or status of this page."
                        initialData={{
                            title: page.title,
                            slug: page.slug,
                            summary: page.summary,
                            content: page.content,
                            is_active: page.is_active,
                            meta_title: page.meta_title ?? '',
                            meta_description: page.meta_description ?? '',
                            meta_keywords: page.meta_keywords ?? '',
                            canonical_url: page.canonical_url ?? '',
                            robots: page.robots ?? 'index, follow',
                            og_title: page.og_title ?? '',
                            og_description: page.og_description ?? '',
                            og_type: page.og_type ?? 'website',
                            og_url: page.og_url ?? '',
                            og_image: page.og_image ?? '',
                            og_image_url: page.og_image_url ?? '',
                            og_image_alt: page.og_image_alt ?? '',
                            og_site_name: page.og_site_name ?? '',
                            twitter_card: page.twitter_card ?? 'summary_large_image',
                            twitter_title: page.twitter_title ?? '',
                            twitter_description: page.twitter_description ?? '',
                            twitter_image: page.twitter_image ?? '',
                            twitter_image_url: page.twitter_image_url ?? '',
                            twitter_site: page.twitter_site ?? '',
                            twitter_creator: page.twitter_creator ?? '',
                            schema_markup: page.schema_markup ?? '',
                        }}
                        fields={getStaticPageFields(pageOptions, page.slug)}
                        submitUrl={route('static-page.update', page.id)}
                        method="post"
                        submitLabel="Update Page"
                        cancelUrl={route('static-page.index')}
                        successMessage="Static page updated successfully."
                    />
                </div>
            </div>
        </AppLayout>
    );
}

