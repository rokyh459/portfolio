// Keep the catalog in JSON syntax for PHP. Examples are illustrative.
const projects = [
  {
    "id": 1,
    "title": "Flixoo",
    "slug": "flixoo",
    "category": "Streaming",
    "description": "An OTT content management system for publishing video and monetizing a streaming catalog.",
    "thumbnail": "assets/projects/flixoo.webp",
    "gallery": [
      "assets/projects/flixoo.webp"
    ],
    "technologies": [
      "Laravel",
      "PHP",
      "MySQL",
      "Bootstrap"
    ],
    "features": [
      "Movies & series",
      "Live channels",
      "Subscription plans",
      "Localization"
    ],
    "challenge": "Streaming teams need to manage how titles appear to viewers and decide which content earns revenue.",
    "solution": "Flixoo connects the catalog viewers browse with the publishing and monetization tools used by operators.",
    "liveUrl": "https://demo.flixoo.app/",
    "githubUrl": null,
    "featured": true,
    "status": "Built & maintained",
    "example": "Midnight Coast",
    "steps": [
      [
        "Add a documentary",
        "Enter a title, synopsis and cover image for Midnight Coast."
      ],
      [
        "Set access",
        "Offer a free trailer and reserve the full documentary for subscribers."
      ],
      [
        "Check the viewer experience",
        "Open the published title as a visitor to review the trailer and access prompt."
      ]
    ],
    "accent": "#fc4184",
    "type": "OTT streaming CMS",
    "audience": "Streaming businesses",
    "role": "I built and maintained the Laravel product behind Flixoo, a CMS for managing movies, series and live television.",
    "overview": "An operator can organize an on-demand library and live channels, then decide how viewers gain access. The viewer side brings those choices together in a single streaming catalog.",
    "modules": [
      [
        "clapperboard",
        "Movies & series",
        "Organize standalone films and episodic releases in the same catalog."
      ],
      [
        "radio",
        "Live channels",
        "Publish live TV alongside on-demand titles. Supported sources include M3U8, MP4 and RTMP."
      ],
      [
        "credit-card",
        "Subscription plans",
        "Manage plans that determine which content subscribers can watch."
      ],
      [
        "languages",
        "Localization",
        "Present the service in multiple languages, including right-to-left layouts."
      ],
      [
        "cloud",
        "Media storage",
        "Connect the catalog to media stored on S3, DigitalOcean or Wasabi."
      ],
      [
        "wallet",
        "Payment gateways",
        "Support paid access through a choice of payment providers."
      ]
    ],
    "stages": [
      "Search the film catalog",
      "Review access options",
      "Preview the viewer journey"
    ]
  },
  {
    "id": 2,
    "title": "Atlas",
    "slug": "atlas",
    "category": "Business directory",
    "description": "A searchable business directory that helps customers discover nearby services.",
    "thumbnail": "assets/projects/atlas.webp",
    "gallery": [
      "assets/projects/atlas.webp"
    ],
    "technologies": [
      "Laravel",
      "PHP",
      "MySQL",
      "Bootstrap"
    ],
    "features": [
      "Business listings",
      "Advanced search",
      "Service booking",
      "Featured placements"
    ],
    "challenge": "A customer looking for a local service needs to narrow a large directory to relevant businesses.",
    "solution": "Atlas gives businesses a listing and lets visitors explore services through a searchable directory.",
    "liveUrl": "https://demo.creativeitem.com/atlas-laravel",
    "githubUrl": null,
    "featured": true,
    "status": "Contributor",
    "example": "Bengal Coffee Lab",
    "steps": [
      [
        "Create a listing",
        "Give the café a description, a Dhaka address and opening hours."
      ],
      [
        "Find a business",
        "Search for coffee in Dhaka and compare nearby listings."
      ],
      [
        "Review the profile",
        "Open the café profile and check the hours before visiting."
      ]
    ],
    "accent": "#cb80ff",
    "type": "Business directory",
    "audience": "Directory operators",
    "role": "I contributed to the Laravel directory product that connects local businesses with customers searching for services.",
    "overview": "A business owner needs a place to present services, while a visitor needs a way to find and book them. Atlas links those tasks through individual listings and an agent dashboard.",
    "modules": [
      [
        "map-pin",
        "Business listings",
        "Present each business with its own listing and service information."
      ],
      [
        "search",
        "Advanced search",
        "Narrow the directory to local providers that match a visitor’s needs."
      ],
      [
        "calendar-days",
        "Service booking",
        "Let a visitor move from reviewing a business to requesting a booking."
      ],
      [
        "star",
        "Featured placements",
        "Give selected listings more visibility and offer a way to monetize the directory."
      ],
      [
        "layout-dashboard",
        "Agent dashboard",
        "Give agents a dedicated space to manage listings."
      ],
      [
        "banknote",
        "Directory revenue",
        "Offer paid placement options to businesses seeking greater visibility."
      ]
    ],
    "stages": [
      "Explore the directory",
      "Compare nearby providers",
      "Review booking options"
    ]
  },
  {
    "id": 3,
    "title": "Academy",
    "slug": "academy",
    "category": "Education",
    "description": "A learning management system for course providers and their students.",
    "thumbnail": "assets/projects/lms.webp",
    "gallery": [
      "assets/projects/lms.webp"
    ],
    "technologies": [
      "Laravel",
      "PHP",
      "MySQL",
      "Bootstrap"
    ],
    "features": [
      "Course manager",
      "Quiz system",
      "Student dashboard",
      "Certificate builder"
    ],
    "challenge": "A course provider has to organize materials, publish courses and keep the learning experience clear for students.",
    "solution": "Academy brings course management and delivery together so instructors and learners work from the same course structure.",
    "liveUrl": "https://demo.creativeitem.com/academy",
    "githubUrl": null,
    "featured": true,
    "status": "Built & maintained",
    "example": "Laravel Foundations",
    "steps": [
      [
        "Plan the syllabus",
        "Group lessons into routing, controllers and database modules."
      ],
      [
        "Publish a course",
        "Add a course description, prerequisites and an introductory lesson."
      ],
      [
        "Explore as a student",
        "Browse the course outline and open the first lesson on routing."
      ]
    ],
    "accent": "#9467ff",
    "type": "Learning management system",
    "audience": "Instructors & learners",
    "role": "I built and maintained the Laravel learning platform, supporting the product used by course creators and students.",
    "overview": "An instructor can prepare a course and check understanding through quizzes. Learners can return to their dashboard, continue their studies and access certificates.",
    "modules": [
      [
        "book-open",
        "Course manager",
        "Organize lessons into courses and prepare materials for publication."
      ],
      [
        "list-checks",
        "Quiz system",
        "Add knowledge checks so students can test what they have learned."
      ],
      [
        "graduation-cap",
        "Student dashboard",
        "Give students a dedicated place to find their learning materials."
      ],
      [
        "award",
        "Certificate builder",
        "Create certificates that recognize course completion."
      ],
      [
        "panels-top-left",
        "Page design",
        "Use the visual builder to arrange the school’s public homepage."
      ],
      [
        "smartphone",
        "Mobile learning",
        "Give students a mobile app option for learning away from a desktop."
      ]
    ],
    "stages": [
      "Plan course modules",
      "Prepare lesson content",
      "Open a student preview"
    ]
  },
  {
    "id": 4,
    "title": "Insight CRM",
    "slug": "insight-crm",
    "category": "Business software",
    "description": "A SaaS workspace for customer relationships and project coordination.",
    "thumbnail": "assets/projects/crm.webp",
    "gallery": [
      "assets/projects/crm.webp"
    ],
    "technologies": [
      "Laravel",
      "PHP",
      "MySQL",
      "Bootstrap"
    ],
    "features": [
      "Client records",
      "Project dashboard",
      "Timesheets",
      "Invoicing"
    ],
    "challenge": "Account details and delivery tasks can get separated when a team hands off a new project.",
    "solution": "Insight CRM brings the customer record and project workspace into the same product.",
    "liveUrl": "https://demo.creativeitem.com/crm",
    "githubUrl": null,
    "featured": false,
    "status": "Contributor",
    "example": "Studio website launch",
    "steps": [
      [
        "Record the brief",
        "Create a customer record with the studio’s launch requirements."
      ],
      [
        "Organize delivery",
        "Break delivery into design, build and review tasks."
      ],
      [
        "Prepare an update",
        "Review the open items before the next customer call."
      ]
    ],
    "accent": "#e280c1",
    "type": "Project management SaaS",
    "audience": "Agencies & client teams",
    "role": "I contributed to the Laravel CRM, a shared workspace for managing clients and project delivery.",
    "overview": "A project dashboard puts tasks, team progress and time records together. Client management and invoicing keep the commercial side of a project connected to delivery.",
    "modules": [
      [
        "users",
        "Client records",
        "Keep customer information organized across multiple engagements."
      ],
      [
        "kanban",
        "Project dashboard",
        "Review tasks and team progress before a delivery meeting."
      ],
      [
        "clock",
        "Timesheets",
        "Track time spent on project work and review team activity."
      ],
      [
        "receipt",
        "Invoicing",
        "Manage invoices alongside client relationships and project records."
      ],
      [
        "messages-square",
        "Team communication",
        "Keep client and team conversations in the workspace."
      ],
      [
        "calendar-days",
        "Appointments",
        "Schedule meetings alongside ongoing client work."
      ]
    ],
    "stages": [
      "Record a project brief",
      "Review project tasks",
      "Prepare a client update"
    ],
    "reference": "https://creativeitem.com/public/index.php/insight-crm-saas-laravel-project-manager"
  },
  {
    "id": 5,
    "title": "Neoflex",
    "slug": "neoflex",
    "category": "Streaming",
    "description": "A movie streaming product for businesses launching a digital cinema catalog.",
    "thumbnail": "assets/projects/neoflex3.webp",
    "gallery": [
      "assets/projects/neoflex3.webp"
    ],
    "technologies": [
      "Laravel",
      "PHP",
      "MySQL"
    ],
    "features": [
      "Movie discovery",
      "Series catalog",
      "Viewer accounts",
      "Membership packages"
    ],
    "challenge": "A movie library needs a clear route from discovering a title to watching it.",
    "solution": "Neoflex connects movie browsing with a dedicated streaming experience.",
    "liveUrl": "https://demo.creativeitem.com/neoflex3",
    "githubUrl": null,
    "featured": false,
    "status": "Contributor",
    "example": "After the Rain",
    "steps": [
      [
        "Browse the library",
        "Explore a selection of independent dramas."
      ],
      [
        "Choose a film",
        "Review the synopsis of After the Rain before deciding to watch."
      ],
      [
        "Start watching",
        "Open the player and begin the film."
      ]
    ],
    "accent": "#fa795b",
    "type": "Subscription movie portal",
    "audience": "Streaming audiences",
    "role": "I contributed as a developer to the Laravel movie portal and its subscription-based viewing experience.",
    "overview": "Visitors can explore movies and series before choosing a subscription. Packages offer different account allowances, so the same service can support an individual or multiple viewers.",
    "modules": [
      [
        "film",
        "Movie discovery",
        "Explore a film library and discover titles by genre."
      ],
      [
        "tv",
        "Series catalog",
        "Offer episodic viewing alongside standalone movies."
      ],
      [
        "user-round",
        "Viewer accounts",
        "Let viewers register and sign in to manage their access."
      ],
      [
        "layers",
        "Membership packages",
        "Compare monthly plans with different user allowances."
      ]
    ],
    "stages": [
      "Browse the collection",
      "Review a film",
      "Enter the player"
    ],
    "reference": "https://demo.creativeitem.com/neoflex3/packages"
  },
  {
    "id": 6,
    "title": "HelpDX",
    "slug": "helpdx",
    "category": "Business software",
    "description": "A dedicated help desk for organizing customer requests and support work.",
    "thumbnail": "assets/projects/helpdx.webp",
    "gallery": [
      "assets/projects/helpdx.webp"
    ],
    "technologies": [
      "Laravel",
      "PHP",
      "MySQL"
    ],
    "features": [
      "Ticket management",
      "User management",
      "Knowledge base",
      "Google Meet"
    ],
    "challenge": "When support conversations are scattered, a team can lose track of which customers still need help.",
    "solution": "HelpDX gives support work a dedicated home so agents can review requests and follow them to resolution.",
    "liveUrl": null,
    "githubUrl": null,
    "featured": true,
    "status": "RokByte product",
    "example": "Invoice request #1042",
    "steps": [
      [
        "Receive a request",
        "A customer asks for a copy of a missing invoice."
      ],
      [
        "Review the issue",
        "Check the order reference and confirm which invoice is needed."
      ],
      [
        "Resolve the request",
        "Send the invoice and confirm the customer has received it."
      ]
    ],
    "accent": "#4edbc4",
    "type": "Customer support system",
    "audience": "Support teams",
    "role": "I created HelpDX as an independent RokByte product for managing customer requests, support tickets and reusable answers.",
    "overview": "Some customers need help from an agent. Others can resolve a problem with a guide. HelpDX combines ticket handling and a knowledge base, with Google Meet available for conversations that need a call.",
    "modules": [
      [
        "ticket",
        "Ticket management",
        "Organize incoming requests and follow individual support conversations."
      ],
      [
        "users",
        "User management",
        "Manage the people using the support system from one place."
      ],
      [
        "library",
        "Knowledge base",
        "Turn common questions into guides customers can consult on their own."
      ],
      [
        "video",
        "Google Meet",
        "Move a complicated support issue into a live video conversation."
      ],
      [
        "monitor-smartphone",
        "Responsive interface",
        "Open support pages on desktop or mobile screens."
      ],
      [
        "search",
        "Search visibility",
        "Make public help content easier for search engines to discover."
      ]
    ],
    "stages": [
      "Open the request",
      "Review order details",
      "Confirm resolution"
    ]
  }
];
