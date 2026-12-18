<?php
// Starter content, inserted the first time the database tables are created.

function seed_products(): array
{
    return array (
  0 => 
  array (
    'slug' => 'pro-titan-hip',
    'sku' => 'MOL-THR-9021',
    'name' => 'ProTitan™ Total Hip Replacement System',
    'category' => 'Joint Replacements',
    'material' => 'Titanium Alloy (Ti-6Al-4V) & CoCrMo',
    'certification' => 'ISO 9001:2015 & MSME Certified Distributor',
    'image' => '/images/698c43ed432314ea73136553_Card_Image.webp',
    'summary' => 'High-precision modular femoral heads and porous-coated stems for enhanced osseointegration and long-term joint stability.',
    'specs' => 
    array (
      0 => 'Porous titanium coating for primary mechanical stability',
      1 => 'High-polished cobalt-chrome alloy modular heads',
      2 => 'Ultra-high molecular weight polyethylene acetabular liner',
      3 => 'Available in 12 anatomical sizes (Left & Right offset options)',
      4 => 'Precision machined taper neck connection reducing fretting corrosion',
      5 => 'Biocompatible hydroxyapatite (HA) surface treatment option',
    ),
  ),
  1 => 
  array (
    'slug' => 'flexilock-knee',
    'sku' => 'MOL-TKR-4410',
    'name' => 'FlexiLock™ Biconcave Knee Implant Set',
    'category' => 'Joint Replacements',
    'material' => 'Cobalt-Chrome & Highly Crosslinked Polyethylene',
    'certification' => 'ISO 9001:2015 & MSME Certified Distributor',
    'image' => '/images/698c8190d729cfa8619f96cf_download_2.webp',
    'summary' => 'Anatomically contoured total knee joint replacement engineered for optimal articulation kinematic performance.',
    'specs' => 
    array (
      0 => 'High-flexion femoral component supporting up to 145° bend',
      1 => 'Deep tibial locking mechanism preventing polyethylene wear',
      2 => 'Patellar resurfacing button with triple peg fixation',
      3 => 'Biocompatible surface finishing minimizing friction',
      4 => 'Symmetric & asymmetric tibial tray options for Asian morphometry',
    ),
  ),
  2 => 
  array (
    'slug' => 'veloplate-trauma',
    'sku' => 'MOL-TRM-3108',
    'name' => 'VeloPlate™ Titanium Trauma Locking System',
    'category' => 'Trauma & Fixation',
    'material' => 'Medical Grade Ti-6Al-4V Grade 5',
    'certification' => 'ISO 9001:2015 & MSME Certified Distributor',
    'image' => '/images/698c8238c6804b943f934e98_Card_Image_3.webp',
    'summary' => 'Low-profile anatomical locking compression plates and self-tapping screws for complex distal & proximal fracture fixation.',
    'specs' => 
    array (
      0 => 'Combi-holes allowing both locking and cortex screw insertion',
      1 => 'Pre-contoured anatomical shapes reducing operative bending time',
      2 => 'Color-coded titanium screws (3.5mm / 4.5mm / 5.0mm)',
      3 => 'Tapered plate ends for minimally invasive percutaneous insertion',
      4 => 'High fatigue strength designed for early patient weight-bearing',
    ),
  ),
  3 => 
  array (
    'slug' => 'verteguard-spine',
    'sku' => 'MOL-SPN-7702',
    'name' => 'VerteGuard™ Pedicle Screw & Spinal Rod System',
    'category' => 'Spine & Arthroscopy',
    'material' => 'Titanium & PEEK (Polyether Ether Ketone)',
    'certification' => 'ISO 9001:2015 & MSME Certified Distributor',
    'image' => '/images/698c8275ddd097906e5f0ebc_Card_Image_4.webp',
    'summary' => 'Dynamic polyaxial spinal pedicle screws and interbody cages designed for multi-level lumbar & thoracic stabilization.',
    'specs' => 
    array (
      0 => 'Polyaxial screw head allowing up to 55° multi-angle trajectory',
      1 => 'Friction-head design preventing premature screw floppiness',
      2 => 'Radiolucent PEEK lumbar cages with tantalum markers',
      3 => 'Self-breaking set screws ensuring accurate torque tightening',
      4 => 'Transverse rod connectors for rigid posterior column fixation',
    ),
  ),
  4 => 
  array (
    'slug' => 'ultracut-power-tools',
    'sku' => 'MOL-INS-1190',
    'name' => 'UltraCut™ High-Torque Surgical Power Tool Set',
    'category' => 'Instruments & Tools',
    'material' => 'Autoclavable 316L Stainless Steel & Aluminum',
    'certification' => 'ISO 9001:2015 & MSME Certified Distributor',
    'image' => '/images/698c81b6e95d89b9e26989dc_Card_Image_1.webp',
    'summary' => 'Heavy-duty autoclavable battery-powered surgical drill and sagittal saw system for orthopaedic operating suites.',
    'specs' => 
    array (
      0 => 'Variable speed trigger (0 - 1,200 RPM high torque mode)',
      1 => 'Li-ion quick-recharge battery module with thermal protection',
      2 => 'Cannulated drill handpiece for K-wire & intramedullary pin driving',
      3 => 'IPX7 waterproof rating for steam sterilization',
      4 => 'Quick-coupling attachment for AO & Jacob chucks',
    ),
  ),
  5 => 
  array (
    'slug' => 'endojoint-arthroscopy',
    'sku' => 'MOL-ART-5044',
    'name' => 'EndoJoint™ Arthroscopy Anchors & Cannulas',
    'category' => 'Spine & Arthroscopy',
    'material' => 'PEEK & Biocomposite Polymer',
    'certification' => 'ISO 9001:2015 & MSME Certified Distributor',
    'image' => '/images/698c82a83074d76d7d745c04_download_7.webp',
    'summary' => 'Knotless suture anchors and fluid management cannulas for shoulder rotator cuff and knee ACL ligament reconstruction.',
    'specs' => 
    array (
      0 => 'High pull-out strength biocomposite thread geometry',
      1 => 'Pre-loaded with UltraBraid™ high-molecular suture tapes',
      2 => 'Flexible transparent arthroscopic working cannulas with valves',
      3 => 'Sterile single-use surgical packaging',
      4 => 'Vented anchor body design promoting bone marrow ingress',
    ),
  ),
  6 => 
  array (
    'slug' => 'orthoshield-drapes',
    'sku' => 'MOL-SGD-8812',
    'name' => 'OrthoShield™ Sterile Operating Suite Packs',
    'category' => 'Surgical Goods',
    'material' => 'Medical Grade Non-Woven Polypropylene',
    'certification' => 'ISO 9001 & MSME Certified',
    'image' => '/images/698c83651ab19382d4fa35d7_Card_Image_5.webp',
    'summary' => 'Comprehensive sterile surgical drape packs, fluid collection pouches, and reinforced operating gowns for orthopaedic surgeries.',
    'specs' => 
    array (
      0 => 'Impermeable fluid barrier with integrated incision film',
      1 => 'Low-linting SMS fabric reducing bacterial contamination',
      2 => 'Includes arm/leg sleeves and cable holding Velcro straps',
      3 => 'EO Gas sterilized with double indicator strip',
      4 => 'Heavy-duty absorbent reinforcements in high-fluid zones',
    ),
  ),
  7 => 
  array (
    'slug' => 'optifix-external-fixator',
    'sku' => 'MOL-TRM-6620',
    'name' => 'OptiFix™ External Ring Fixator System',
    'category' => 'Trauma & Fixation',
    'material' => 'Carbon Fiber & Stainless Steel',
    'certification' => 'ISO 9001:2015 & MSME Certified Distributor',
    'image' => '/images/698c81e8ff1f0106581b1d49_Card_Image_2.webp',
    'summary' => 'Radiolucent carbon fiber circular rings and threaded rods for complex open fractures, deformity correction, and limb lengthening.',
    'specs' => 
    array (
      0 => 'Ultra-lightweight carbon fiber rings offering 100% X-ray translucency',
      1 => 'Adjustable telescopic struts with millimeter gradient markings',
      2 => 'Self-drilling Schanz pins with anti-pin-tract infection coating',
      3 => 'Modular connecting clamps for quick intraoperative setup',
      4 => 'Hinge joints enabling progressive angular contracture correction',
    ),
  ),
);
}

function site_faqs(): array
{
    return array (
  0 => 
  array (
    'q' => 'When was MediOrtho Link founded and where are you located?',
    'a' => 'MediOrtho Link was founded in the year 2013 in Bangalore. We operate from No. 18, 1st Floor, 1st Main Road, Gokul 1st Stage, 3rd Phase, Yeshwanthpur, Bangalore, Karnataka - 560022.',
  ),
  1 => 
  array (
    'q' => 'What certifications does MediOrtho Link hold?',
    'a' => 'We are certified by the Government of India with ISO 9001:2015 & MSME Registration, ensuring all orthopaedic implants and surgical goods meet international global quality standards.',
  ),
  2 => 
  array (
    'q' => 'What products does MediOrtho Link distribute?',
    'a' => 'We specialize in Orthopaedic Implants (joint replacement, trauma plates, interlocking systems, spinal fixation) and Surgical Goods & Instruments for hospitals and surgical centers.',
  ),
  3 => 
  array (
    'q' => 'How do you partner with orthopedic surgeons and medical device manufacturers?',
    'a' => 'We partner with reliable & innovative manufacturers to provide clinical and commercial expertise and a strong sales network across the Indian subcontinent. We also collaborate directly with orthopedic surgeons and academicians to transform clinical insights into tangible surgical implants.',
  ),
  4 => 
  array (
    'q' => 'What are MediOrtho Link’s core principles?',
    'a' => 'Our business is built on 3 core principles: 1. Compliance (ISO 9001:2015 adherence), 2. Quality Assurance (stringent quality norms and thorough checks), and 3. Commitment (collaboration and innovation in orthopedic care).',
  ),
);
}

function default_settings(): array
{
    return [
        'brandBio' => 'MediOrtho Link is a renowned distributor of orthopaedic implants and surgical goods, founded in 2013 in Bangalore. Certified by the Government of India with ISO 9001:2015 and MSME registration, we connect healthcare professionals with exceptional orthopaedic implants and surgical goods, fostering excellence in patient care.',
        'addressLine1' => 'No. 18, 1st Floor, 1st Main Road, Gokul 1st Stage, 3rd Phase',
        'addressLine2' => 'Yeshwanthpur, Bangalore, Karnataka - 560022',
        'certificationText' => 'ISO 9001:2015 & MSME, Govt. of India Certified',
        'officePhone' => '+91 98451 64422',
        'salesPhone' => '+91 94830 64422',
        'email' => 'mediortholink4@gmail.com',
        'secondaryEmail' => 'info@mediortholink.com',
        'businessHours' => '',
        'whatsappNumber' => '919845164422',
        'whatsappMessage' => "Hi MediOrtho Link, I'd like to know more about your orthopaedic implants & surgical goods.",
        'officeVideo' => 'https://www.youtube.com/watch?v=4NMSXPWwakM',
    ];
}

function seed_blogs(): array
{
    return [[
        'slug' => 'bring-life-back-to-your-bones',
        'title' => 'Bring Life Back to Your Bones',
        'excerpt' => "We are India's most reputed distributors of orthopaedic implants in Bangalore, started in 2013 with 15 years of experience.",
        'content' => "<p>We are India's most reputed <strong>Distributors of Implants</strong> in Bangalore, started in 2013 with 15 years of experience.</p>
<h2>Our Certifications</h2>
<ul>
<li>Certified by the Government of India</li>
<li>ISO 9001:2015 Registered</li>
<li>MSME Registered</li>
</ul>
<p>Our head office is situated in Bangalore, serving healthcare professionals with global-quality orthopaedic implants and surgical goods.</p>",
        'cover_image' => '',
        'author' => 'Medi Ortho',
        'published_date' => '2017-06-06',
    ]];
}

/** [kicker, title, subtitle, image, image_position, button_text, button_link] */
function seed_banners(): array
{
    return [
        ['Govt. ISO 9001:2015 & MSME Certified', 'Orthopaedic Implants & Surgical Goods', 'Global-quality joint, trauma and spine implants distributed from Bangalore to hospitals across India since 2013.', '/images/banners/hip-replacement-xray.jpg', '65% 50%', 'Request Implants', '/appointment'],
        ['Trauma & Fixation', 'Precision Built for Faster Recovery', 'Locking plates, interlocking nails and external fixators engineered for confident fracture management.', '/images/banners/trauma-plate-xray.jpg', '65% 50%', 'Explore Trauma Range', '/services'],
        ['Surgeon Partnerships', 'Clinical Insight, Tangible Implants', 'We work side by side with orthopaedic surgeons and academicians to source exactly what the OT needs.', '/images/banners/tibial-nail-xray.jpg', '65% 50%', 'Partner With Us', '/contact'],
        ['Hand, Wrist & Small Bone', 'Bringing Life Back To Your Bones', 'Specialised small-fragment systems and surgical instruments, delivered direct to the operating theatre.', '/images/banners/wrist-plate-xray.jpg', '65% 50%', 'View Products', '/services'],
    ];
}

/** [name, tagline, image] — name must match the product "category" field. */
function seed_categories(): array
{
    return [
        ['Joint Replacements', 'Hip & knee arthroplasty systems', '/images/698c43ed432314ea73136553_Card_Image.webp'],
        ['Trauma & Fixation', 'Plates, screws & fixators', '/images/new/TRAUMA-Surgical-home-page-Category-600x452.jpg'],
        ['Spine & Arthroscopy', 'Spinal fixation & sports medicine', '/images/new/SPINE-Surgical-home-page-Category-600x452.jpg'],
        ['Instruments & Tools', 'Power tools & OT instruments', '/images/new/SURGICAL-INSTRUMENTS-Surgical-home-page-Category-600x452.jpg'],
        ['Surgical Goods', 'Sterile drapes, packs & consumables', '/images/698c83651ab19382d4fa35d7_Card_Image_5.webp'],
    ];
}

/** Product range imported from the previous mediortholink.com website (images + catalogue PDFs). */
function main_site_products(): array
{
    return [
    [
        "slug" => "nailing",
        "name" => "Intramedullary Nailing System",
        "sku" => "MOL-TR-NAIL",
        "category" => "Trauma & Fixation",
        "subcategory" => "Nailing Systems",
        "summary" => "Intramedullary nailing system for long-bone fracture fixation. Download the catalogue for the complete range of nails, screws and sizes.",
        "image" => "/images/products/nailing.jpg",
        "brochure" => "/catalogues/nailing.pdf"
    ],
    [
        "slug" => "ttc-nailing",
        "name" => "TTC Nailing (Tibio-Talo-Calcaneal)",
        "sku" => "MOL-TR-TTC",
        "category" => "Trauma & Fixation",
        "subcategory" => "Nailing Systems",
        "summary" => "Tibio-talo-calcaneal (hindfoot arthrodesis) nailing system. Download the catalogue for available lengths, diameters and locking options.",
        "image" => "/images/products/ttc-nailing.png",
        "brochure" => "/catalogues/ttc-nailing.pdf"
    ],
    [
        "slug" => "mtn",
        "name" => "MTN Nailing System",
        "sku" => "MOL-TR-MTN",
        "category" => "Trauma & Fixation",
        "subcategory" => "Nailing Systems",
        "summary" => "MTN nailing system for fracture fixation. Download the catalogue for the full range of sizes and options.",
        "image" => "/images/products/mtn.png",
        "brochure" => "/catalogues/mtn.pdf"
    ],
    [
        "slug" => "mrfn",
        "name" => "MRFN Nailing System",
        "sku" => "MOL-TR-MRFN",
        "category" => "Trauma & Fixation",
        "subcategory" => "Nailing Systems",
        "summary" => "MRFN nailing system for fracture fixation. Download the catalogue for the full range of sizes and options.",
        "image" => "/images/products/mrfn.png",
        "brochure" => "/catalogues/mrfn.pdf"
    ],
    [
        "slug" => "locking-plates",
        "name" => "Locking Plates",
        "sku" => "MOL-TR-LCP",
        "category" => "Trauma & Fixation",
        "subcategory" => "Plating Systems",
        "summary" => "Anatomical and straight locking plates with locking screws for stable fracture fixation. Download the catalogue for every plate profile and size.",
        "image" => "/images/products/locking-plates.jpg",
        "brochure" => "/catalogues/locking-plates.pdf"
    ],
    [
        "slug" => "pelvic-implant",
        "name" => "Pelvic Implants",
        "sku" => "MOL-TR-PEL",
        "category" => "Trauma & Fixation",
        "subcategory" => "Pelvic & Acetabular",
        "summary" => "Plates and screws for pelvic and acetabular fracture fixation. Download the catalogue for the complete range.",
        "image" => "/images/products/pelvic-implant.jpg",
        "brochure" => "/catalogues/pelvic-implant.pdf"
    ],
    [
        "slug" => "foot-and-hand-implant",
        "name" => "Foot & Hand Implants",
        "sku" => "MOL-TR-FH",
        "category" => "Trauma & Fixation",
        "subcategory" => "Foot & Hand",
        "summary" => "Small-fragment plates and screws for foot and hand surgery. Download the catalogue for the complete range.",
        "image" => "/images/products/foot-and-hand-implant.jpeg",
        "brochure" => "/catalogues/foot-and-hand-implant.pdf"
    ],
    [
        "slug" => "mini-plate",
        "name" => "Maxillofacial Mini Plates",
        "sku" => "MOL-TR-MAX",
        "category" => "Trauma & Fixation",
        "subcategory" => "Maxillofacial",
        "summary" => "Mini plates and screws for maxillofacial fracture fixation. Download the catalogue for available shapes and sizes.",
        "image" => "/images/products/mini-plate.jpeg",
        "brochure" => "/catalogues/mini-plate.pdf"
    ],
    [
        "slug" => "a-o-clamp",
        "name" => "AO Clamp External Fixator",
        "sku" => "MOL-TR-AOC",
        "category" => "Trauma & Fixation",
        "subcategory" => "External Fixators",
        "summary" => "AO-type clamps and components for external fixation frames. Download the catalogue for the complete range of clamps, rods and pins.",
        "image" => "/images/products/a-o-clamp.jpeg",
        "brochure" => "/catalogues/a-o-clamp.pdf"
    ],
    [
        "slug" => "implant-catalogue",
        "name" => "Trauma Implant Catalogue",
        "sku" => "MOL-TR-CAT",
        "category" => "Trauma & Fixation",
        "subcategory" => "Catalogues",
        "summary" => "Our complete trauma implant catalogue covering plates, screws, nails and external fixation. Download the PDF to browse the full range.",
        "image" => "/images/products/implant-catalogue.png",
        "brochure" => "/catalogues/implant-catalogue.pdf"
    ],
    [
        "slug" => "bipolar",
        "name" => "Bipolar Hip Prosthesis",
        "sku" => "MOL-JR-BIP",
        "category" => "Joint Replacements",
        "subcategory" => "Hip Arthroplasty",
        "summary" => "Bipolar hip prosthesis for hemiarthroplasty. Download the catalogue for head and stem sizes.",
        "image" => "/images/products/bipolar.jpeg",
        "brochure" => "/catalogues/bipolar.pdf"
    ],
    [
        "slug" => "acl-screw",
        "name" => "ACL Interference Screw",
        "sku" => "MOL-AR-ACL",
        "category" => "Spine & Arthroscopy",
        "subcategory" => "Arthroscopy & Sports Medicine",
        "summary" => "Interference screws for ACL graft fixation. Download the catalogue for available diameters and lengths.",
        "image" => "/images/products/acl-screw.jpg",
        "brochure" => "/catalogues/acl-screw.pdf"
    ],
    [
        "slug" => "al-button",
        "name" => "AL Button (Adjustable Loop)",
        "sku" => "MOL-AR-ALB",
        "category" => "Spine & Arthroscopy",
        "subcategory" => "Arthroscopy & Sports Medicine",
        "summary" => "Adjustable-loop cortical button for ligament graft suspension. Download the catalogue for available sizes.",
        "image" => "/images/products/al-button.jpg",
        "brochure" => "/catalogues/al-button.pdf"
    ],
    [
        "slug" => "spine-implant",
        "name" => "Spine Implants",
        "sku" => "MOL-SP-IMP",
        "category" => "Spine & Arthroscopy",
        "subcategory" => "Spinal Fixation",
        "summary" => "Pedicle screws, rods and spinal fixation implants. Download the catalogue for the complete range.",
        "image" => "/images/products/spine-implant.jpeg",
        "brochure" => "/catalogues/spine-implant.pdf"
    ]
];
}

/** [name, group, city, logo] — client institutions supplied by MediOrtho Link. */
function seed_clients(): array
{
    return [
        ['Sparsh Hospital', 'Private Hospitals', 'Bangalore', '/images/clients/sparsh-hospital.svg'],
        ['Manipal Hospitals', 'Private Hospitals', 'Bangalore', '/images/clients/manipal-hospitals.svg'],
        ['Trilife Hospital', 'Private Hospitals', 'Bangalore', '/images/clients/trilife-hospital.png'],
        ['Fortis Hospital', 'Private Hospitals', 'Bangalore', '/images/clients/fortis.svg'],
        ['Sagar Hospitals', 'Private Hospitals', 'Bangalore', '/images/clients/sagar-hospitals.png'],
        ['Narayana Hrudayalaya Hospital', 'Private Hospitals', 'Bangalore', '/images/clients/narayana-hrudayalaya.png'],
        ['Boss Multispeciality Hospital', 'Private Hospitals', 'Kamakshipalya, Bangalore', '/images/clients/boss-multispeciality.png'],
        ['Victoria Hospital', 'Government Institutions', 'Bangalore', ''],
        ['Bowring & Lady Curzon Hospital', 'Government Institutions', 'Bangalore', ''],
        ['Sanjay Gandhi Institute of Trauma & Orthopaedics', 'Government Institutions', 'Bangalore', '/images/clients/sgito.png'],
        ['Chikkamagaluru Institute of Medical Sciences', 'Government Institutions', 'Chikkamagaluru', ''],
        ['Shimoga Institute of Medical Sciences', 'Government Institutions', 'Shivamogga', ''],
        ['Vydehi Institute of Medical Sciences', 'Private Medical Colleges', 'Bangalore', '/images/clients/vydehi.png'],
        ['Siddaganga Medical College', 'Private Medical Colleges', 'Tumakuru', '/images/clients/siddaganga.png'],
        ['BGS Global Institute of Medical Sciences', 'Private Medical Colleges', 'Bangalore', '/images/clients/bgs-gims.svg'],
        ['Sridevi Institute of Medical Sciences', 'Private Medical Colleges', 'Tumakuru', ''],
    ];
}

/** [title, category, image, caption] — the company's own photos. */
function seed_gallery(): array
{
    return [
        ['Reception & front desk', 'Our Office', '/images/own/reception-team.jpg', 'Our Yeshwanthpur head office, where surgeons and hospital teams are welcomed.'],
        ['Office lobby', 'Our Office', '/images/own/office-lobby.jpg', 'Lobby and meeting rooms at the Bangalore head office.'],
        ['Serving India & Karnataka', 'Our Office', '/images/own/office-map-wall-blue.jpg', 'The coverage wall at our office.'],
        ['Coverage wall', 'Our Office', '/images/own/office-map-wall-green.jpg', ''],
        ['Coverage wall at night', 'Our Office', '/images/own/office-map-wall-red.jpg', ''],
        ['Award ceremony', 'Awards & Recognition', '/images/own/award-ceremony.jpg', 'MediOrtho Link, Bangalore receiving an industry award on stage.'],
        ['KODA Udyamita Samarambha 2025', 'Awards & Recognition', '/images/own/award-koda-2025.jpg', 'Award from the Karnataka Orthopaedic Distributors Association, Bengaluru 2025.'],
        ['Karnataka recognition award', 'Awards & Recognition', '/images/own/award-karnataka-map.jpg', ''],
        ['KODA membership certificate', 'Certificates', '/images/own/cert-koda-membership-clean.jpg', ''],
        ['Nebula Surgical dealership certificate', 'Certificates', '/images/own/cert-nebula-dealership-clean.jpg', ''],
    ];
}

/** [title, issuer, description, image, document PDF] */
function seed_certificates(): array
{
    return [
        ['ISO 9001:2015 Certified', 'TSN Certification Pvt. Ltd. (EUAS accredited)', 'Quality management system certified for the distribution of orthopaedic implants & surgical instruments. Certificate No. TSNUK38107, valid until 03-01-2027.', '/images/certificates/iso-9001-2015.jpg', '/docs/iso-9001-2015-certificate.pdf'],
        ['Udyam (MSME) Registration', 'Ministry of MSME, Government of India', 'Registered micro enterprise, classified for 2026-27 — Udyam Registration No. UDYAM-KR-03-0017575, incorporated 10/04/2013.', '/images/certificates/udyam-msme-2026.jpg', '/docs/udyam-registration-certificate-2026.pdf'],
        ['Drug Licence (Form 20B & 21B)', 'Drugs Control Department, Government of Karnataka', 'Licensed to stock and sell medical devices from our Yeshwanthpur, Bangalore premises.', '/images/certificates/drug-licence.jpg', '/docs/drug-licence.pdf'],
        ['GST Registration', 'Government of India', 'GSTIN 29BCLPK9548R1ZB — registered under the Karnataka Goods and Services Tax Act, 2017.', '/images/certificates/gst-registration.jpg', '/docs/gst-registration.pdf'],
        ['Certificate of Membership — KODA 027', 'Karnataka Orthopaedic Distributors Association', 'Valued member of KODA (Reg. No. DRBI/SOR/673/2023-2024), working towards the betterment of healthcare in Karnataka.', '/images/own/cert-koda-membership-clean.jpg', ''],
        ['Certificate of Dealership', 'Nebula Surgical Pvt. Ltd., Rajkot', 'Official dealer of Nebula orthopaedic implants and instruments for Bengaluru.', '/images/own/cert-nebula-dealership-clean.jpg', ''],
    ];
}

/** Own product photos used in place of the stock category pictures. */
function own_category_images(): array
{
    return [
        'Joint Replacements' => '/images/products/bipolar.jpeg',
        'Trauma & Fixation' => '/images/new/TRAUMA-Surgical-home-page-Category-600x452.jpg',
        'Spine & Arthroscopy' => '/images/new/SPINE-Surgical-home-page-Category-600x452.jpg',
        'Instruments & Tools' => '/images/new/SURGICAL-INSTRUMENTS-Surgical-home-page-Category-600x452.jpg',
        'Surgical Goods' => '/images/new/ARTHROSCOPIC-SYSTEM-Surgical-home-page-Category-600x452.jpg',
    ];
}
