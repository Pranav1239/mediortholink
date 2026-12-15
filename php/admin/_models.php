<?php
declare(strict_types=1);

/**
 * Content types managed by admin/content.php.
 * Field types: text, textarea, html, image, number, date, lines (stored as JSON list), select, slug, readonly.
 */
function admin_models(): array
{
    $categoryOptions = ['Orthopaedic Implants', 'Surgical Goods & Instruments', 'Manufacturer Partnership', 'Surgeon / Clinical Collaboration'];

    return [
        'products' => [
            'label' => 'Products', 'singular' => 'Product', 'title' => 'name',
            'order' => 'sort_order ASC, id ASC',
            'search' => ['name', 'sku', 'category', 'subcategory', 'material'],
            'list' => ['image' => 'Image', 'name' => 'Name', 'sku' => 'SKU', 'category' => 'Category', 'subcategory' => 'Subcategory', 'sort_order' => 'Order'],
            'view' => fn(array $r) => '/services/' . rawurlencode($r['slug']),
            'fields' => [
                'name' => ['label' => 'Product name', 'type' => 'text', 'required' => true],
                'slug' => ['label' => 'URL slug', 'type' => 'slug', 'from' => 'name', 'required' => true, 'help' => 'Used in the page address: /services/<slug>. Lowercase letters, numbers and dashes.'],
                'sku' => ['label' => 'SKU', 'type' => 'text', 'required' => true],
                'category' => ['label' => 'Category', 'type' => 'text', 'required' => true, 'datalist' => 'category', 'help' => 'Products are grouped by this in the menu and catalog filters.'],
                'subcategory' => ['label' => 'Subcategory', 'type' => 'text', 'datalist' => 'subcategory'],
                'material' => ['label' => 'Material & standard', 'type' => 'text'],
                'certification' => ['label' => 'Certification', 'type' => 'text'],
                'image' => ['label' => 'Product image', 'type' => 'image'],
                'brochure' => ['label' => 'Catalogue PDF', 'type' => 'pdf', 'help' => 'Optional. Shown as a "Download Catalogue" button on the product page.'],
                'summary' => ['label' => 'Summary', 'type' => 'textarea'],
                'specs' => ['label' => 'Specifications', 'type' => 'lines', 'help' => 'One specification per line.'],
                'sort_order' => ['label' => 'Display order', 'type' => 'number', 'help' => 'Lower numbers show first in the catalog.'],
            ],
        ],
        'banners' => [
            'label' => 'Home Banners', 'singular' => 'Banner', 'title' => 'title',
            'order' => 'sort_order ASC, id ASC',
            'search' => ['title', 'kicker', 'subtitle'],
            'list' => ['image' => 'Image', 'title' => 'Title', 'kicker' => 'Small label', 'sort_order' => 'Order'],
            'fields' => [
                'kicker' => ['label' => 'Small label above title', 'type' => 'text'],
                'title' => ['label' => 'Headline', 'type' => 'text', 'required' => true],
                'subtitle' => ['label' => 'Description', 'type' => 'textarea'],
                'image' => ['label' => 'Banner image (wide, at least 1920×900)', 'type' => 'image', 'required' => true],
                'image_position' => ['label' => 'Image focus point', 'type' => 'text', 'help' => 'Which part of the photo stays visible when cropped, e.g. "50% 50%" (centre) or "70% 40%".'],
                'button_text' => ['label' => 'Button text', 'type' => 'text'],
                'button_link' => ['label' => 'Button link', 'type' => 'text', 'help' => 'e.g. /services, /appointment or /services?category=Trauma%20%26%20Fixation'],
                'sort_order' => ['label' => 'Display order', 'type' => 'number'],
            ],
        ],
        'categories' => [
            'label' => 'Categories', 'singular' => 'Category', 'title' => 'name',
            'order' => 'sort_order ASC, id ASC',
            'search' => ['name', 'tagline'],
            'list' => ['image' => 'Image', 'name' => 'Category', 'tagline' => 'Tagline', 'show_on_home' => 'On home', 'sort_order' => 'Order'],
            'fields' => [
                'name' => ['label' => 'Category name', 'type' => 'text', 'required' => true, 'datalist' => 'name', 'help' => 'Must match the Category typed on products exactly. Categories without an entry here still appear, using a product photo.'],
                'tagline' => ['label' => 'Tagline', 'type' => 'text', 'help' => 'Short line under the name, e.g. "Plates, screws & fixators".'],
                'image' => ['label' => 'Card image', 'type' => 'image'],
                'show_on_home' => ['label' => 'Show on home page', 'type' => 'select', 'options' => ['1', '0'], 'labels' => ['1' => 'Yes', '0' => 'No'], 'required' => true, 'default' => fn() => '1'],
                'sort_order' => ['label' => 'Display order', 'type' => 'number'],
            ],
        ],
        'blogs' => [
            'label' => 'Blog Posts', 'singular' => 'Blog Post', 'title' => 'title',
            'order' => 'published_date DESC, id DESC',
            'search' => ['title', 'excerpt', 'author'],
            'list' => ['cover_image' => 'Cover', 'title' => 'Title', 'author' => 'Author', 'published_date' => 'Published'],
            'view' => fn(array $r) => '/blogs/' . rawurlencode($r['slug']),
            'fields' => [
                'title' => ['label' => 'Title', 'type' => 'text', 'required' => true],
                'slug' => ['label' => 'URL slug', 'type' => 'slug', 'from' => 'title', 'required' => true, 'help' => 'Used in the page address: /blogs/<slug>.'],
                'published_date' => ['label' => 'Published date', 'type' => 'date', 'required' => true, 'default' => fn() => date('Y-m-d')],
                'author' => ['label' => 'Author', 'type' => 'text'],
                'excerpt' => ['label' => 'Excerpt', 'type' => 'textarea', 'help' => 'Short summary shown on blog cards.'],
                'cover_image' => ['label' => 'Cover image', 'type' => 'image'],
                'content' => ['label' => 'Content (HTML)', 'type' => 'html', 'required' => true, 'help' => 'HTML is allowed: <p>, <h2>, <ul><li>, <strong>, <a href="">, <img src="">.'],
            ],
        ],
        'testimonials' => [
            'label' => 'Testimonials', 'singular' => 'Testimonial', 'title' => 'name',
            'order' => 'sort_order ASC, id ASC',
            'search' => ['name', 'designation', 'quote'],
            'list' => ['image' => 'Photo', 'name' => 'Name', 'designation' => 'Designation', 'sort_order' => 'Order'],
            'fields' => [
                'name' => ['label' => 'Name', 'type' => 'text', 'required' => true],
                'designation' => ['label' => 'Designation', 'type' => 'text'],
                'quote' => ['label' => 'Quote', 'type' => 'textarea', 'required' => true],
                'image' => ['label' => 'Photo', 'type' => 'image'],
                'sort_order' => ['label' => 'Display order', 'type' => 'number'],
            ],
        ],
        'leadership' => [
            'label' => 'Leadership', 'singular' => 'Team Member', 'title' => 'name',
            'order' => 'sort_order ASC, id ASC',
            'search' => ['name', 'role'],
            'list' => ['image' => 'Photo', 'name' => 'Name', 'role' => 'Role', 'sort_order' => 'Order'],
            'fields' => [
                'name' => ['label' => 'Name', 'type' => 'text', 'required' => true],
                'role' => ['label' => 'Role', 'type' => 'text', 'required' => true],
                'image' => ['label' => 'Photo', 'type' => 'image'],
                'sort_order' => ['label' => 'Display order', 'type' => 'number'],
            ],
        ],
        'faqs' => [
            'label' => 'FAQs', 'singular' => 'FAQ', 'title' => 'question',
            'order' => 'sort_order ASC, id ASC',
            'search' => ['question', 'answer'],
            'list' => ['question' => 'Question', 'sort_order' => 'Order'],
            'fields' => [
                'question' => ['label' => 'Question', 'type' => 'text', 'required' => true],
                'answer' => ['label' => 'Answer', 'type' => 'textarea', 'required' => true],
                'sort_order' => ['label' => 'Display order', 'type' => 'number'],
            ],
        ],
        'clients' => [
            'label' => 'Our Clients', 'singular' => 'Client', 'title' => 'name',
            'order' => 'sort_order ASC, id ASC',
            'search' => ['name', 'client_group', 'city'],
            'list' => ['logo' => 'Logo', 'name' => 'Name', 'client_group' => 'Group', 'city' => 'City', 'sort_order' => 'Order'],
            'view' => fn(array $r) => '/clients',
            'fields' => [
                'name' => ['label' => 'Hospital / institution name', 'type' => 'text', 'required' => true],
                'client_group' => ['label' => 'Group', 'type' => 'select', 'options' => ['Private Hospitals', 'Government Institutions', 'Private Medical Colleges'], 'required' => true],
                'city' => ['label' => 'City', 'type' => 'text'],
                'logo' => ['label' => 'Logo', 'type' => 'image', 'help' => 'Official logo on a white or transparent background. Without a logo the name is shown as a badge.'],
                'sort_order' => ['label' => 'Display order', 'type' => 'number'],
            ],
        ],
        'gallery' => [
            'label' => 'Gallery', 'singular' => 'Photo', 'title' => 'title',
            'order' => 'sort_order ASC, id ASC',
            'search' => ['title', 'category', 'caption'],
            'list' => ['image' => 'Photo', 'title' => 'Title', 'category' => 'Album', 'sort_order' => 'Order'],
            'view' => fn(array $r) => '/gallery',
            'fields' => [
                'title' => ['label' => 'Title', 'type' => 'text', 'required' => true],
                'category' => ['label' => 'Album', 'type' => 'text', 'required' => true, 'datalist' => 'category', 'help' => 'Photos are grouped by album, e.g. Our Office, Awards & Recognition, Events.'],
                'image' => ['label' => 'Photo', 'type' => 'image', 'required' => true],
                'caption' => ['label' => 'Caption', 'type' => 'textarea'],
                'sort_order' => ['label' => 'Display order', 'type' => 'number'],
            ],
        ],
        'certificates' => [
            'label' => 'Certificates', 'singular' => 'Certificate', 'title' => 'title',
            'order' => 'sort_order ASC, id ASC',
            'search' => ['title', 'issuer', 'description'],
            'list' => ['image' => 'Image', 'title' => 'Title', 'issuer' => 'Issued by', 'sort_order' => 'Order'],
            'view' => fn(array $r) => '/certificates',
            'fields' => [
                'title' => ['label' => 'Certificate name', 'type' => 'text', 'required' => true],
                'issuer' => ['label' => 'Issued by', 'type' => 'text'],
                'description' => ['label' => 'Description', 'type' => 'textarea'],
                'image' => ['label' => 'Photo / scan of the certificate', 'type' => 'image'],
                'document' => ['label' => 'Certificate PDF', 'type' => 'pdf', 'help' => 'Optional. Adds a "View PDF" button.'],
                'sort_order' => ['label' => 'Display order', 'type' => 'number'],
            ],
        ],
        'inquiries' => [
            'label' => 'Inquiries', 'singular' => 'Inquiry', 'title' => 'name',
            'order' => 'created_at DESC, id DESC',
            'search' => ['name', 'phone', 'category', 'city'],
            'creatable' => false, 'exportable' => true,
            'filter' => ['field' => 'status', 'options' => ['New', 'Contacted', 'Quoted', 'Closed', 'Spam']],
            'list' => ['created_at' => 'Received', 'name' => 'Name / Facility', 'phone' => 'Phone', 'category' => 'Category', 'source' => 'Form', 'status' => 'Status'],
            'fields' => [
                'name' => ['label' => 'Name / facility', 'type' => 'text', 'required' => true],
                'phone' => ['label' => 'Phone', 'type' => 'text', 'required' => true],
                'category' => ['label' => 'Category', 'type' => 'select', 'options' => $categoryOptions, 'required' => true],
                'preferred_date' => ['label' => 'Preferred contact date', 'type' => 'date'],
                'city' => ['label' => 'City / location', 'type' => 'text'],
                'source' => ['label' => 'Submitted from', 'type' => 'readonly'],
                'created_at' => ['label' => 'Received', 'type' => 'readonly'],
                'status' => ['label' => 'Status', 'type' => 'select', 'options' => ['New', 'Contacted', 'Quoted', 'Closed', 'Spam'], 'required' => true],
                'notes' => ['label' => 'Internal notes', 'type' => 'textarea', 'help' => 'Only visible to admins.'],
            ],
        ],
    ];
}
