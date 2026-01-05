const BASE_PAGE_OPTIONS = [
    { value: 'return-policy', label: 'Return Policy' },
    { value: 'privacy-policy', label: 'Privacy & Security' },
    { value: 'terms-and-conditions', label: 'Terms & Conditions' },
];

const formatLabel = (slug) =>
    slug
        .split('-')
        .map((word) => word.charAt(0).toUpperCase() + word.slice(1))
        .join(' ');

export const getStaticPageFields = (providedOptions = [], currentSlug = '') => {
    const sourceOptions = providedOptions.length ? providedOptions : BASE_PAGE_OPTIONS;
    let pageOptions = [...sourceOptions];

    if (currentSlug && !pageOptions.some((option) => option.value === currentSlug)) {
        pageOptions.push({
            value: currentSlug,
            label: formatLabel(currentSlug),
        });
    }

    const baseFields = [
        {
            name: 'slug',
            label: 'Page',
            type: 'select',
            required: true,
            options: pageOptions,
            onChange: ({ value, setData }) => {
                const option = pageOptions.find((opt) => opt.value === value);
                if (option) {
                    setData('title', option.label);
                }
            },
        },
        { name: 'title', label: 'Title', type: 'text', required: true, readOnly: true, helpText: 'Auto-filled based on selected page' },
        { name: 'summary', label: 'Summary', type: 'textarea', rows: 3 },
        { name: 'content', label: 'Content', type: 'richtext', required: true },
        { name: 'is_active', label: 'Active', type: 'switch' },
    ];

    const seoFields = [
        { name: 'meta_title', label: 'Meta Title', type: 'text' },
        { name: 'meta_description', label: 'Meta Description', type: 'textarea', rows: 3 },
        { name: 'meta_keywords', label: 'Meta Keywords', type: 'textarea', rows: 2, helpText: 'Comma separated keywords' },
        { name: 'canonical_url', label: 'Canonical URL', type: 'url' },
        { name: 'robots', label: 'Robots', type: 'text', placeholder: 'index, follow' },

        { name: 'og_title', label: 'OG Title', type: 'text' },
        { name: 'og_description', label: 'OG Description', type: 'textarea', rows: 3 },
        { name: 'og_type', label: 'OG Type', type: 'text', placeholder: 'website' },
        { name: 'og_url', label: 'OG URL', type: 'url' },
        { name: 'og_image_url', label: 'OG Image URL', type: 'url' },
        { name: 'og_image', label: 'OG Image Path', type: 'text' },
        { name: 'og_image_alt', label: 'OG Image Alt Text', type: 'text' },
        { name: 'og_site_name', label: 'OG Site Name', type: 'text' },

        { name: 'twitter_card', label: 'Twitter Card', type: 'text', placeholder: 'summary_large_image' },
        { name: 'twitter_title', label: 'Twitter Title', type: 'text' },
        { name: 'twitter_description', label: 'Twitter Description', type: 'textarea', rows: 3 },
        { name: 'twitter_image_url', label: 'Twitter Image URL', type: 'url' },
        { name: 'twitter_image', label: 'Twitter Image Path', type: 'text' },
        { name: 'twitter_site', label: 'Twitter Site', type: 'text' },
        { name: 'twitter_creator', label: 'Twitter Creator', type: 'text' },

        { name: 'schema_markup', label: 'Schema Markup (JSON-LD)', type: 'textarea', rows: 6 },
    ];

    return [...baseFields, ...seoFields];
};

