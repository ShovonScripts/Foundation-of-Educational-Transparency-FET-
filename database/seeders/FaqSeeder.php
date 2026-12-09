<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            [
                'category' => 'About FET',
                'question' => 'What is the Foundation of Educational Transparency (FET)?',
                'answer' => 'The Foundation of Educational Transparency (FET) is a nonprofit educational organization based in Dhaka, Bangladesh. Our mission is to promote transparency, accountability, equal opportunities, and quality education by creating awareness, supporting educational initiatives, conducting research, and empowering students, teachers, parents, and educational institutions.',
            ],
            [
                'category' => 'About PEN',
                'question' => 'What is PEN (Positive Education for Nation)?',
                'answer' => 'PEN (Positive Education for Nation) is the flagship initiative of FET. It is an open educational platform where students, teachers, parents, researchers, and education professionals can publish articles, opinions, experiences, success stories, and constructive ideas to improve education and inspire positive change.',
            ],
            [
                'category' => 'About PEN',
                'question' => 'Who can contribute articles or opinions to PEN?',
                'answer' => 'Anyone passionate about education is welcome to contribute. This includes students, teachers, parents, researchers, education professionals, school and college administrators, university faculty members, and education advocates. All submissions are reviewed before publication to ensure quality and relevance.',
            ],
            [
                'category' => 'About PEN',
                'question' => 'Is there any fee to publish an article on PEN?',
                'answer' => 'No. Publishing educational articles, opinions, and research through PEN is completely free. Our goal is to encourage meaningful educational discussions and make quality knowledge accessible to everyone.',
            ],
            [
                'category' => 'About PEN',
                'question' => 'How can I submit my article or educational content?',
                'answer' => 'You can submit your article through the PEN section of our website or by contacting the Foundation of Educational Transparency directly. After editorial review, approved articles will be published with proper author attribution.',
            ],
            [
                'category' => 'About PEN',
                'question' => 'What types of educational content does FET publish?',
                'answer' => 'We publish a wide range of educational content, including educational research, opinion articles, teaching strategies, student success stories, parenting guidance, education policy discussions, career and skill development, technology in education, book reviews, and inspirational educational experiences.',
            ],
            [
                'category' => 'Programs & Events',
                'question' => 'Does FET organize educational programs and events?',
                'answer' => 'Yes. FET regularly organizes seminars, workshops, awareness campaigns, educational discussions, community programs, and other initiatives that promote transparency, innovation, and excellence in education.',
            ],
            [
                'category' => 'Get Involved',
                'question' => 'How can I become a volunteer or partner with FET?',
                'answer' => 'We welcome individuals and organizations who share our vision. You can join as a volunteer, educational contributor, institutional partner, sponsor, or collaborator by contacting us through the Contact page or submitting a partnership request.',
            ],
            [
                'category' => 'Get Involved',
                'question' => 'How does FET ensure the quality of published content?',
                'answer' => 'Every submitted article and resource goes through an editorial review process. We encourage factual, respectful, and constructive content that supports educational development. Content that contains misinformation, plagiarism, offensive language, or unrelated topics will not be published.',
            ],
            [
                'category' => 'Stay Connected',
                'question' => 'How can I stay updated with FET activities and new publications?',
                'answer' => 'You can stay connected by visiting our website regularly, following our official social media platforms, subscribing to our newsletter, and reading the latest updates in the PEN, News, Events, and Blog sections. This way, you\'ll receive updates on new educational articles, upcoming events, publications, and organizational activities.',
            ],
        ];

        foreach ($faqs as $index => $faq) {
            Faq::create([
                'question' => $faq['question'],
                'answer' => $faq['answer'],
                'category' => $faq['category'],
                'status' => 'active',
                'sort_order' => $index + 1,
            ]);
        }

        $this->command->info('FAQ seeded successfully.');
    }
}
