<?php

namespace App\Support;

class IconOptions
{
    /**
     * Curated Iconify icon choices for admin "icon" fields, grouped for a
     * searchable Select — human-readable labels instead of raw Iconify ids
     * (e.g. "Laravel" instead of "logos:laravel"), since that's the whole
     * problem this replaces a plain text input for.
     *
     * @return array<string, array<string, string>>
     */
    public static function grouped(): array
    {
        return [
            'Languages & frameworks' => [
                'logos:php' => 'PHP',
                'logos:laravel' => 'Laravel',
                'logos:javascript' => 'JavaScript',
                'logos:typescript-icon' => 'TypeScript',
                'logos:react' => 'React',
                'logos:vue' => 'Vue.js',
                'logos:nextjs-icon' => 'Next.js',
                'logos:nodejs-icon' => 'Node.js',
                'logos:python' => 'Python',
                'logos:html-5' => 'HTML5',
                'logos:css-3' => 'CSS3',
                'logos:tailwindcss-icon' => 'Tailwind CSS',
            ],
            'Databases & infrastructure' => [
                'logos:mysql-icon' => 'MySQL',
                'logos:postgresql' => 'PostgreSQL',
                'logos:mongodb-icon' => 'MongoDB',
                'logos:docker-icon' => 'Docker',
                'logos:aws' => 'AWS',
                'logos:git-icon' => 'Git',
                'mdi:github' => 'GitHub',
            ],
            'Tools' => [
                'logos:figma' => 'Figma',
                'logos:visual-studio-code' => 'VS Code',
            ],
            'General' => [
                'solar:code-square-bold-duotone' => 'Code / Development',
                'solar:widget-bold-duotone' => 'UI / Frontend',
                'solar:server-bold-duotone' => 'Server / Backend',
                'solar:database-bold-duotone' => 'Database',
                'solar:cloud-bold-duotone' => 'Cloud',
                'solar:smartphone-bold-duotone' => 'Mobile',
                'solar:shield-check-bold-duotone' => 'Security',
                'solar:magnifer-bold-duotone' => 'Inspection / QC',
                'solar:test-tube-bold-duotone' => 'Testing',
                'solar:settings-bold-duotone' => 'Engineering / Systems',
                'solar:layers-bold-duotone' => 'Architecture',
                'solar:bolt-bold-duotone' => 'Performance',
                'solar:chart-bold-duotone' => 'Analytics',
                'solar:users-group-rounded-bold-duotone' => 'Collaboration',
                'solar:pen-bold-duotone' => 'Design',
                'solar:chat-round-dots-bold-duotone' => 'Communication',
                'solar:rocket-bold-duotone' => 'Deployment / Shipping',
                'solar:documents-bold-duotone' => 'Documentation',
            ],
        ];
    }
}
