<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MentumCourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = json_decode(<<<'JSON'
{
  "jee-11": {
    "title": "Mentum Class 11 IIT-JEE Integrated Classroom Programme",
    "exam": "IIT-JEE",
    "class": "11",
    "duration": "2 Years",
    "hours": "1000+",
    "subjects": "Physics, Chemistry & Mathematics",
    "description": "<p>Mentum Class 11 IIT-JEE Classroom Programme is designed around JEE Main and Advanced. Balance Class 11 studies with entrance preparation. Contact Mentum for confirmed batch arrangements.</p>",
    "sections": [
      [
        [
          "Subject coverage",
          "<p>Proposed coverage: Physics, Chemistry & Mathematics. Balance Class 11 studies with entrance preparation.</p>"
        ],
        [
          "Structured classroom learning",
          "<p>Concept explanations and guided exercises for JEE Main and Advanced.</p>"
        ],
        [
          "Regular assessment",
          "<p>Topic tests and mock examinations to identify learning gaps and guide revision.</p>"
        ],
        [
          "Exam practice",
          "<p>Timed exercises and review of mistakes to improve accuracy.</p>"
        ],
        [
          "Interactive learning",
          "<p>Worked examples and classroom discussions to reinforce understanding.</p>"
        ]
      ],
      [
        [
          "Study modules",
          "<p>Topic-wise theory, examples and graded exercises.</p>"
        ],
        [
          "Daily practice",
          "<p>Regular assignments for independent revision and problem solving.</p>"
        ],
        [
          "Progressive practice",
          "<p>Exercises progressing from basic concepts to challenging applications.</p>"
        ],
        [
          "Exam-oriented questions",
          "<p>Previous-year question practice and exam-pattern revision.</p>"
        ]
      ],
      [
        [
          "Academic guidance",
          "<p>Discuss learning goals and study schedules with the centre.</p>"
        ],
        [
          "Doubt support",
          "<p>Ask the centre about available subject-wise doubt-clearing arrangements.</p>"
        ],
        [
          "Progress review",
          "<p>Review assessment outcomes and discuss improvement priorities.</p>"
        ],
        [
          "Revision planning",
          "<p>Organise notes, practice and revision around academic milestones.</p>"
        ],
        [
          "Student support",
          "<p>Contact the centre for batch schedules and academic support details.</p>"
        ]
      ]
    ],
    "card_title": "Class 11 IIT-JEE",
    "card_features": [
      "Concept-based learning",
      "Structured practice",
      "Assessment and revision"
    ],
    "button_text": "Enquire Now",
    "faqs": [
      [
        "Who is this programme for?",
        "<p>Students entering Class 11.</p>"
      ],
      [
        "What is the proposed duration?",
        "<p>2 Years; confirm the schedule with Mentum.</p>"
      ],
      [
        "Which subjects are covered?",
        "<p>Physics, Chemistry & Mathematics.</p>"
      ],
      [
        "How are students assessed?",
        "<p>Ask the centre about the confirmed test calendar and feedback arrangements.</p>"
      ],
      [
        "What are the fees?",
        "<p>Contact Mentum for approved fees and installment options.</p>"
      ],
      [
        "How do I apply?",
        "<p>Submit an admission enquiry to discuss eligibility and availability.</p>"
      ]
    ],
    "seo_title": "Class 11 IIT-JEE Coaching in Howrah | Mentum",
    "seo_description": "Explore the Mentum Class 11 IIT-JEE classroom programme in Liluah, Howrah. Enquire about subjects, duration, admission and fees."
  },
  "jee-12": {
    "title": "Mentum Class 12 IIT-JEE Integrated Classroom Programme",
    "exam": "IIT-JEE",
    "class": "12",
    "duration": "1 Year",
    "hours": "600+",
    "subjects": "Physics, Chemistry & Mathematics",
    "description": "<p>Mentum Class 12 IIT-JEE Classroom Programme is designed around JEE Main and Advanced. Balance Class 12 studies with entrance preparation. Contact Mentum for confirmed batch arrangements.</p>",
    "sections": [
      [
        [
          "Subject coverage",
          "<p>Proposed coverage: Physics, Chemistry & Mathematics. Balance Class 12 studies with entrance preparation.</p>"
        ],
        [
          "Structured classroom learning",
          "<p>Concept explanations and guided exercises for JEE Main and Advanced.</p>"
        ],
        [
          "Regular assessment",
          "<p>Topic tests and mock examinations to identify learning gaps and guide revision.</p>"
        ],
        [
          "Exam practice",
          "<p>Timed exercises and review of mistakes to improve accuracy.</p>"
        ],
        [
          "Interactive learning",
          "<p>Worked examples and classroom discussions to reinforce understanding.</p>"
        ]
      ],
      [
        [
          "Study modules",
          "<p>Topic-wise theory, examples and graded exercises.</p>"
        ],
        [
          "Daily practice",
          "<p>Regular assignments for independent revision and problem solving.</p>"
        ],
        [
          "Progressive practice",
          "<p>Exercises progressing from basic concepts to challenging applications.</p>"
        ],
        [
          "Exam-oriented questions",
          "<p>Previous-year question practice and exam-pattern revision.</p>"
        ]
      ],
      [
        [
          "Academic guidance",
          "<p>Discuss learning goals and study schedules with the centre.</p>"
        ],
        [
          "Doubt support",
          "<p>Ask the centre about available subject-wise doubt-clearing arrangements.</p>"
        ],
        [
          "Progress review",
          "<p>Review assessment outcomes and discuss improvement priorities.</p>"
        ],
        [
          "Revision planning",
          "<p>Organise notes, practice and revision around academic milestones.</p>"
        ],
        [
          "Student support",
          "<p>Contact the centre for batch schedules and academic support details.</p>"
        ]
      ]
    ],
    "card_title": "Class 12 IIT-JEE",
    "card_features": [
      "Concept-based learning",
      "Structured practice",
      "Assessment and revision"
    ],
    "button_text": "Enquire Now",
    "faqs": [
      [
        "Who is this programme for?",
        "<p>Students entering Class 12.</p>"
      ],
      [
        "What is the proposed duration?",
        "<p>1 Year; confirm the schedule with Mentum.</p>"
      ],
      [
        "Which subjects are covered?",
        "<p>Physics, Chemistry & Mathematics.</p>"
      ],
      [
        "How are students assessed?",
        "<p>Ask the centre about the confirmed test calendar and feedback arrangements.</p>"
      ],
      [
        "What are the fees?",
        "<p>Contact Mentum for approved fees and installment options.</p>"
      ],
      [
        "How do I apply?",
        "<p>Submit an admission enquiry to discuss eligibility and availability.</p>"
      ]
    ],
    "seo_title": "Class 12 IIT-JEE Coaching in Howrah | Mentum",
    "seo_description": "Explore the Mentum Class 12 IIT-JEE classroom programme in Liluah, Howrah. Enquire about subjects, duration, admission and fees."
  },
  "jee-dropper": {
    "title": "Mentum Dropper IIT-JEE Classroom Programme",
    "exam": "IIT-JEE",
    "class": "Dropper",
    "duration": "1 Year",
    "hours": "To be confirmed",
    "subjects": "Physics, Chemistry & Mathematics",
    "description": "<p>Mentum Dropper IIT-JEE Classroom Programme is designed around JEE Main and Advanced. Revisit Class 11 and 12 concepts with targeted revision. Contact Mentum for confirmed batch arrangements.</p>",
    "sections": [
      [
        [
          "Subject coverage",
          "<p>Proposed coverage: Physics, Chemistry & Mathematics. Revisit Class 11 and 12 concepts with targeted revision.</p>"
        ],
        [
          "Structured classroom learning",
          "<p>Concept explanations and guided exercises for JEE Main and Advanced.</p>"
        ],
        [
          "Regular assessment",
          "<p>Topic tests and mock examinations to identify learning gaps and guide revision.</p>"
        ],
        [
          "Exam practice",
          "<p>Timed exercises and review of mistakes to improve accuracy.</p>"
        ],
        [
          "Interactive learning",
          "<p>Worked examples and classroom discussions to reinforce understanding.</p>"
        ]
      ],
      [
        [
          "Study modules",
          "<p>Topic-wise theory, examples and graded exercises.</p>"
        ],
        [
          "Daily practice",
          "<p>Regular assignments for independent revision and problem solving.</p>"
        ],
        [
          "Progressive practice",
          "<p>Exercises progressing from basic concepts to challenging applications.</p>"
        ],
        [
          "Exam-oriented questions",
          "<p>Previous-year question practice and exam-pattern revision.</p>"
        ]
      ],
      [
        [
          "Academic guidance",
          "<p>Discuss learning goals and study schedules with the centre.</p>"
        ],
        [
          "Doubt support",
          "<p>Ask the centre about available subject-wise doubt-clearing arrangements.</p>"
        ],
        [
          "Progress review",
          "<p>Review assessment outcomes and discuss improvement priorities.</p>"
        ],
        [
          "Revision planning",
          "<p>Organise notes, practice and revision around academic milestones.</p>"
        ],
        [
          "Student support",
          "<p>Contact the centre for batch schedules and academic support details.</p>"
        ]
      ]
    ],
    "card_title": "Dropper IIT-JEE",
    "card_features": [
      "Concept-based learning",
      "Structured practice",
      "Assessment and revision"
    ],
    "button_text": "Enquire Now",
    "faqs": [
      [
        "Who is this programme for?",
        "<p>Class 12 passed students preparing for another entrance attempt, subject to eligibility.</p>"
      ],
      [
        "What is the proposed duration?",
        "<p>1 Year; confirm the schedule with Mentum.</p>"
      ],
      [
        "Which subjects are covered?",
        "<p>Physics, Chemistry & Mathematics.</p>"
      ],
      [
        "How are students assessed?",
        "<p>Ask the centre about the confirmed test calendar and feedback arrangements.</p>"
      ],
      [
        "What are the fees?",
        "<p>Contact Mentum for approved fees and installment options.</p>"
      ],
      [
        "How do I apply?",
        "<p>Submit an admission enquiry to discuss eligibility and availability.</p>"
      ]
    ],
    "seo_title": "Dropper IIT-JEE Coaching in Howrah | Mentum",
    "seo_description": "Explore the Mentum Dropper IIT-JEE classroom programme in Liluah, Howrah. Enquire about subjects, duration, admission and fees."
  },
  "neet-11": {
    "title": "Mentum Class 11 NEET Integrated Classroom Programme",
    "exam": "NEET",
    "class": "11",
    "duration": "2 Years",
    "hours": "1000+",
    "subjects": "Physics, Chemistry, Botany & Zoology",
    "description": "<p>Mentum Class 11 NEET Classroom Programme is designed around NEET-UG. Balance Class 11 studies with entrance preparation. Contact Mentum for confirmed batch arrangements.</p>",
    "sections": [
      [
        [
          "Subject coverage",
          "<p>Proposed coverage: Physics, Chemistry, Botany & Zoology. Balance Class 11 studies with entrance preparation.</p>"
        ],
        [
          "Structured classroom learning",
          "<p>Concept explanations and guided exercises for NEET-UG.</p>"
        ],
        [
          "Regular assessment",
          "<p>Topic tests and mock examinations to identify learning gaps and guide revision.</p>"
        ],
        [
          "Exam practice",
          "<p>Timed exercises and review of mistakes to improve accuracy.</p>"
        ],
        [
          "Interactive learning",
          "<p>Worked examples and classroom discussions to reinforce understanding.</p>"
        ]
      ],
      [
        [
          "Study modules",
          "<p>Topic-wise theory, examples and graded exercises.</p>"
        ],
        [
          "Daily practice",
          "<p>Regular assignments for independent revision and problem solving.</p>"
        ],
        [
          "Progressive practice",
          "<p>Exercises progressing from basic concepts to challenging applications.</p>"
        ],
        [
          "Exam-oriented questions",
          "<p>Previous-year question practice and exam-pattern revision.</p>"
        ],
        [
          "NCERT-oriented practice",
          "<p>Review textbook concepts, diagrams and statement-based questions.</p>"
        ]
      ],
      [
        [
          "Academic guidance",
          "<p>Discuss learning goals and study schedules with the centre.</p>"
        ],
        [
          "Doubt support",
          "<p>Ask the centre about available subject-wise doubt-clearing arrangements.</p>"
        ],
        [
          "Progress review",
          "<p>Review assessment outcomes and discuss improvement priorities.</p>"
        ],
        [
          "Revision planning",
          "<p>Organise notes, practice and revision around academic milestones.</p>"
        ],
        [
          "Student support",
          "<p>Contact the centre for batch schedules and academic support details.</p>"
        ]
      ]
    ],
    "card_title": "Class 11 NEET",
    "card_features": [
      "Concept-based learning",
      "Structured practice",
      "Assessment and revision"
    ],
    "button_text": "Enquire Now",
    "faqs": [
      [
        "Who is this programme for?",
        "<p>Students entering Class 11.</p>"
      ],
      [
        "What is the proposed duration?",
        "<p>2 Years; confirm the schedule with Mentum.</p>"
      ],
      [
        "Which subjects are covered?",
        "<p>Physics, Chemistry, Botany & Zoology.</p>"
      ],
      [
        "How are students assessed?",
        "<p>Ask the centre about the confirmed test calendar and feedback arrangements.</p>"
      ],
      [
        "What are the fees?",
        "<p>Contact Mentum for approved fees and installment options.</p>"
      ],
      [
        "How do I apply?",
        "<p>Submit an admission enquiry to discuss eligibility and availability.</p>"
      ]
    ],
    "seo_title": "Class 11 NEET Coaching in Howrah | Mentum",
    "seo_description": "Explore the Mentum Class 11 NEET classroom programme in Liluah, Howrah. Enquire about subjects, duration, admission and fees."
  },
  "neet-12": {
    "title": "Mentum Class 12 NEET Classroom Programme",
    "exam": "NEET",
    "class": "12",
    "duration": "1 Year",
    "hours": "To be confirmed",
    "subjects": "Physics, Chemistry, Botany & Zoology",
    "description": "<p>Mentum Class 12 NEET Classroom Programme is designed around NEET-UG. Balance Class 12 studies with entrance preparation. Contact Mentum for confirmed batch arrangements.</p>",
    "sections": [
      [
        [
          "Subject coverage",
          "<p>Proposed coverage: Physics, Chemistry, Botany & Zoology. Balance Class 12 studies with entrance preparation.</p>"
        ],
        [
          "Structured classroom learning",
          "<p>Concept explanations and guided exercises for NEET-UG.</p>"
        ],
        [
          "Regular assessment",
          "<p>Topic tests and mock examinations to identify learning gaps and guide revision.</p>"
        ],
        [
          "Exam practice",
          "<p>Timed exercises and review of mistakes to improve accuracy.</p>"
        ],
        [
          "Interactive learning",
          "<p>Worked examples and classroom discussions to reinforce understanding.</p>"
        ]
      ],
      [
        [
          "Study modules",
          "<p>Topic-wise theory, examples and graded exercises.</p>"
        ],
        [
          "Daily practice",
          "<p>Regular assignments for independent revision and problem solving.</p>"
        ],
        [
          "Progressive practice",
          "<p>Exercises progressing from basic concepts to challenging applications.</p>"
        ],
        [
          "Exam-oriented questions",
          "<p>Previous-year question practice and exam-pattern revision.</p>"
        ],
        [
          "NCERT-oriented practice",
          "<p>Review textbook concepts, diagrams and statement-based questions.</p>"
        ]
      ],
      [
        [
          "Academic guidance",
          "<p>Discuss learning goals and study schedules with the centre.</p>"
        ],
        [
          "Doubt support",
          "<p>Ask the centre about available subject-wise doubt-clearing arrangements.</p>"
        ],
        [
          "Progress review",
          "<p>Review assessment outcomes and discuss improvement priorities.</p>"
        ],
        [
          "Revision planning",
          "<p>Organise notes, practice and revision around academic milestones.</p>"
        ],
        [
          "Student support",
          "<p>Contact the centre for batch schedules and academic support details.</p>"
        ]
      ]
    ],
    "card_title": "Class 12 NEET",
    "card_features": [
      "Concept-based learning",
      "Structured practice",
      "Assessment and revision"
    ],
    "button_text": "Enquire Now",
    "faqs": [
      [
        "Who is this programme for?",
        "<p>Students entering Class 12.</p>"
      ],
      [
        "What is the proposed duration?",
        "<p>1 Year; confirm the schedule with Mentum.</p>"
      ],
      [
        "Which subjects are covered?",
        "<p>Physics, Chemistry, Botany & Zoology.</p>"
      ],
      [
        "How are students assessed?",
        "<p>Ask the centre about the confirmed test calendar and feedback arrangements.</p>"
      ],
      [
        "What are the fees?",
        "<p>Contact Mentum for approved fees and installment options.</p>"
      ],
      [
        "How do I apply?",
        "<p>Submit an admission enquiry to discuss eligibility and availability.</p>"
      ]
    ],
    "seo_title": "Class 12 NEET Coaching in Howrah | Mentum",
    "seo_description": "Explore the Mentum Class 12 NEET classroom programme in Liluah, Howrah. Enquire about subjects, duration, admission and fees."
  },
  "neet-dropper": {
    "title": "Mentum Dropper NEET Classroom Programme",
    "exam": "NEET",
    "class": "Dropper",
    "duration": "1 Year",
    "hours": "To be confirmed",
    "subjects": "Physics, Chemistry, Botany & Zoology",
    "description": "<p>Mentum Dropper NEET Classroom Programme is designed around NEET-UG. Revisit Class 11 and 12 concepts with targeted revision. Contact Mentum for confirmed batch arrangements.</p>",
    "sections": [
      [
        [
          "Subject coverage",
          "<p>Proposed coverage: Physics, Chemistry, Botany & Zoology. Revisit Class 11 and 12 concepts with targeted revision.</p>"
        ],
        [
          "Structured classroom learning",
          "<p>Concept explanations and guided exercises for NEET-UG.</p>"
        ],
        [
          "Regular assessment",
          "<p>Topic tests and mock examinations to identify learning gaps and guide revision.</p>"
        ],
        [
          "Exam practice",
          "<p>Timed exercises and review of mistakes to improve accuracy.</p>"
        ],
        [
          "Interactive learning",
          "<p>Worked examples and classroom discussions to reinforce understanding.</p>"
        ]
      ],
      [
        [
          "Study modules",
          "<p>Topic-wise theory, examples and graded exercises.</p>"
        ],
        [
          "Daily practice",
          "<p>Regular assignments for independent revision and problem solving.</p>"
        ],
        [
          "Progressive practice",
          "<p>Exercises progressing from basic concepts to challenging applications.</p>"
        ],
        [
          "Exam-oriented questions",
          "<p>Previous-year question practice and exam-pattern revision.</p>"
        ],
        [
          "NCERT-oriented practice",
          "<p>Review textbook concepts, diagrams and statement-based questions.</p>"
        ]
      ],
      [
        [
          "Academic guidance",
          "<p>Discuss learning goals and study schedules with the centre.</p>"
        ],
        [
          "Doubt support",
          "<p>Ask the centre about available subject-wise doubt-clearing arrangements.</p>"
        ],
        [
          "Progress review",
          "<p>Review assessment outcomes and discuss improvement priorities.</p>"
        ],
        [
          "Revision planning",
          "<p>Organise notes, practice and revision around academic milestones.</p>"
        ],
        [
          "Student support",
          "<p>Contact the centre for batch schedules and academic support details.</p>"
        ]
      ]
    ],
    "card_title": "Dropper NEET",
    "card_features": [
      "Concept-based learning",
      "Structured practice",
      "Assessment and revision"
    ],
    "button_text": "Enquire Now",
    "faqs": [
      [
        "Who is this programme for?",
        "<p>Class 12 passed students preparing for another entrance attempt, subject to eligibility.</p>"
      ],
      [
        "What is the proposed duration?",
        "<p>1 Year; confirm the schedule with Mentum.</p>"
      ],
      [
        "Which subjects are covered?",
        "<p>Physics, Chemistry, Botany & Zoology.</p>"
      ],
      [
        "How are students assessed?",
        "<p>Ask the centre about the confirmed test calendar and feedback arrangements.</p>"
      ],
      [
        "What are the fees?",
        "<p>Contact Mentum for approved fees and installment options.</p>"
      ],
      [
        "How do I apply?",
        "<p>Submit an admission enquiry to discuss eligibility and availability.</p>"
      ]
    ],
    "seo_title": "Dropper NEET Coaching in Howrah | Mentum",
    "seo_description": "Explore the Mentum Dropper NEET classroom programme in Liluah, Howrah. Enquire about subjects, duration, admission and fees."
  },
  "foundation-8": {
    "title": "Mentum Class 8 Foundation Classroom Programme",
    "exam": "Foundation",
    "class": "8",
    "duration": "1 Year",
    "hours": "To be confirmed",
    "subjects": "Science, Mathematics, Social Science & English",
    "description": "<p>Mentum Class 8 Foundation Classroom Programme is designed around school examinations and early competitive-exam foundations. Build core concepts and school-level problem-solving skills. Contact Mentum for confirmed batch arrangements.</p>",
    "sections": [
      [
        [
          "Subject coverage",
          "<p>Proposed coverage: Science, Mathematics, Social Science & English. Build core concepts and school-level problem-solving skills.</p>"
        ],
        [
          "Structured classroom learning",
          "<p>Concept explanations and guided exercises for school examinations and early competitive-exam foundations.</p>"
        ],
        [
          "Regular assessment",
          "<p>Topic tests and mock examinations to identify learning gaps and guide revision.</p>"
        ],
        [
          "Exam practice",
          "<p>Timed exercises and review of mistakes to improve accuracy.</p>"
        ],
        [
          "Interactive learning",
          "<p>Worked examples and classroom discussions to reinforce understanding.</p>"
        ]
      ],
      [
        [
          "Study modules",
          "<p>Topic-wise theory, examples and graded exercises.</p>"
        ],
        [
          "Daily practice",
          "<p>Regular assignments for independent revision and problem solving.</p>"
        ],
        [
          "Progressive practice",
          "<p>Exercises progressing from basic concepts to challenging applications.</p>"
        ],
        [
          "Exam-oriented questions",
          "<p>School-style and introductory competitive questions.</p>"
        ],
        [
          "Foundation readiness",
          "<p>Strengthen reasoning and application skills before advanced entrance preparation.</p>"
        ]
      ],
      [
        [
          "Academic guidance",
          "<p>Discuss learning goals and study schedules with the centre.</p>"
        ],
        [
          "Doubt support",
          "<p>Ask the centre about available subject-wise doubt-clearing arrangements.</p>"
        ],
        [
          "Progress review",
          "<p>Review assessment outcomes and discuss improvement priorities.</p>"
        ],
        [
          "Revision planning",
          "<p>Organise notes, practice and revision around academic milestones.</p>"
        ],
        [
          "Student support",
          "<p>Contact the centre for batch schedules and academic support details.</p>"
        ]
      ]
    ],
    "card_title": "Class 8 Foundation",
    "card_features": [
      "Concept-based learning",
      "Structured practice",
      "Assessment and revision"
    ],
    "button_text": "Enquire Now",
    "faqs": [
      [
        "Who is this programme for?",
        "<p>Students entering Class 8.</p>"
      ],
      [
        "What is the proposed duration?",
        "<p>1 Year; confirm the schedule with Mentum.</p>"
      ],
      [
        "Which subjects are covered?",
        "<p>Science, Mathematics, Social Science & English.</p>"
      ],
      [
        "How are students assessed?",
        "<p>Ask the centre about the confirmed test calendar and feedback arrangements.</p>"
      ],
      [
        "What are the fees?",
        "<p>Contact Mentum for approved fees and installment options.</p>"
      ],
      [
        "How do I apply?",
        "<p>Submit an admission enquiry to discuss eligibility and availability.</p>"
      ]
    ],
    "seo_title": "Class 8 Foundation Coaching in Howrah | Mentum",
    "seo_description": "Explore the Mentum Class 8 Foundation classroom programme in Liluah, Howrah. Enquire about subjects, duration, admission and fees."
  },
  "foundation-9": {
    "title": "Mentum Class 9 Foundation Classroom Programme",
    "exam": "Foundation",
    "class": "9",
    "duration": "1 Year",
    "hours": "To be confirmed",
    "subjects": "Science, Mathematics, Social Science & English",
    "description": "<p>Mentum Class 9 Foundation Classroom Programme is designed around school examinations and early competitive-exam foundations. Build core concepts and school-level problem-solving skills. Contact Mentum for confirmed batch arrangements.</p>",
    "sections": [
      [
        [
          "Subject coverage",
          "<p>Proposed coverage: Science, Mathematics, Social Science & English. Build core concepts and school-level problem-solving skills.</p>"
        ],
        [
          "Structured classroom learning",
          "<p>Concept explanations and guided exercises for school examinations and early competitive-exam foundations.</p>"
        ],
        [
          "Regular assessment",
          "<p>Topic tests and mock examinations to identify learning gaps and guide revision.</p>"
        ],
        [
          "Exam practice",
          "<p>Timed exercises and review of mistakes to improve accuracy.</p>"
        ],
        [
          "Interactive learning",
          "<p>Worked examples and classroom discussions to reinforce understanding.</p>"
        ]
      ],
      [
        [
          "Study modules",
          "<p>Topic-wise theory, examples and graded exercises.</p>"
        ],
        [
          "Daily practice",
          "<p>Regular assignments for independent revision and problem solving.</p>"
        ],
        [
          "Progressive practice",
          "<p>Exercises progressing from basic concepts to challenging applications.</p>"
        ],
        [
          "Exam-oriented questions",
          "<p>School-style and introductory competitive questions.</p>"
        ],
        [
          "Foundation readiness",
          "<p>Strengthen reasoning and application skills before advanced entrance preparation.</p>"
        ]
      ],
      [
        [
          "Academic guidance",
          "<p>Discuss learning goals and study schedules with the centre.</p>"
        ],
        [
          "Doubt support",
          "<p>Ask the centre about available subject-wise doubt-clearing arrangements.</p>"
        ],
        [
          "Progress review",
          "<p>Review assessment outcomes and discuss improvement priorities.</p>"
        ],
        [
          "Revision planning",
          "<p>Organise notes, practice and revision around academic milestones.</p>"
        ],
        [
          "Student support",
          "<p>Contact the centre for batch schedules and academic support details.</p>"
        ]
      ]
    ],
    "card_title": "Class 9 Foundation",
    "card_features": [
      "Concept-based learning",
      "Structured practice",
      "Assessment and revision"
    ],
    "button_text": "Enquire Now",
    "faqs": [
      [
        "Who is this programme for?",
        "<p>Students entering Class 9.</p>"
      ],
      [
        "What is the proposed duration?",
        "<p>1 Year; confirm the schedule with Mentum.</p>"
      ],
      [
        "Which subjects are covered?",
        "<p>Science, Mathematics, Social Science & English.</p>"
      ],
      [
        "How are students assessed?",
        "<p>Ask the centre about the confirmed test calendar and feedback arrangements.</p>"
      ],
      [
        "What are the fees?",
        "<p>Contact Mentum for approved fees and installment options.</p>"
      ],
      [
        "How do I apply?",
        "<p>Submit an admission enquiry to discuss eligibility and availability.</p>"
      ]
    ],
    "seo_title": "Class 9 Foundation Coaching in Howrah | Mentum",
    "seo_description": "Explore the Mentum Class 9 Foundation classroom programme in Liluah, Howrah. Enquire about subjects, duration, admission and fees."
  },
  "foundation-10": {
    "title": "Mentum Class 10 Foundation Classroom Programme",
    "exam": "Foundation",
    "class": "10",
    "duration": "1 Year",
    "hours": "To be confirmed",
    "subjects": "Science, Mathematics, Social Science & English",
    "description": "<p>Mentum Class 10 Foundation Classroom Programme is designed around school examinations and early competitive-exam foundations. Build core concepts and school-level problem-solving skills. Contact Mentum for confirmed batch arrangements.</p>",
    "sections": [
      [
        [
          "Subject coverage",
          "<p>Proposed coverage: Science, Mathematics, Social Science & English. Build core concepts and school-level problem-solving skills.</p>"
        ],
        [
          "Structured classroom learning",
          "<p>Concept explanations and guided exercises for school examinations and early competitive-exam foundations.</p>"
        ],
        [
          "Regular assessment",
          "<p>Topic tests and mock examinations to identify learning gaps and guide revision.</p>"
        ],
        [
          "Exam practice",
          "<p>Timed exercises and review of mistakes to improve accuracy.</p>"
        ],
        [
          "Interactive learning",
          "<p>Worked examples and classroom discussions to reinforce understanding.</p>"
        ]
      ],
      [
        [
          "Study modules",
          "<p>Topic-wise theory, examples and graded exercises.</p>"
        ],
        [
          "Daily practice",
          "<p>Regular assignments for independent revision and problem solving.</p>"
        ],
        [
          "Progressive practice",
          "<p>Exercises progressing from basic concepts to challenging applications.</p>"
        ],
        [
          "Exam-oriented questions",
          "<p>School-style and introductory competitive questions.</p>"
        ],
        [
          "Foundation readiness",
          "<p>Strengthen reasoning and application skills before advanced entrance preparation.</p>"
        ]
      ],
      [
        [
          "Academic guidance",
          "<p>Discuss learning goals and study schedules with the centre.</p>"
        ],
        [
          "Doubt support",
          "<p>Ask the centre about available subject-wise doubt-clearing arrangements.</p>"
        ],
        [
          "Progress review",
          "<p>Review assessment outcomes and discuss improvement priorities.</p>"
        ],
        [
          "Revision planning",
          "<p>Organise notes, practice and revision around academic milestones.</p>"
        ],
        [
          "Student support",
          "<p>Contact the centre for batch schedules and academic support details.</p>"
        ]
      ]
    ],
    "card_title": "Class 10 Foundation",
    "card_features": [
      "Concept-based learning",
      "Structured practice",
      "Assessment and revision"
    ],
    "button_text": "Enquire Now",
    "faqs": [
      [
        "Who is this programme for?",
        "<p>Students entering Class 10.</p>"
      ],
      [
        "What is the proposed duration?",
        "<p>1 Year; confirm the schedule with Mentum.</p>"
      ],
      [
        "Which subjects are covered?",
        "<p>Science, Mathematics, Social Science & English.</p>"
      ],
      [
        "How are students assessed?",
        "<p>Ask the centre about the confirmed test calendar and feedback arrangements.</p>"
      ],
      [
        "What are the fees?",
        "<p>Contact Mentum for approved fees and installment options.</p>"
      ],
      [
        "How do I apply?",
        "<p>Submit an admission enquiry to discuss eligibility and availability.</p>"
      ]
    ],
    "seo_title": "Class 10 Foundation Coaching in Howrah | Mentum",
    "seo_description": "Explore the Mentum Class 10 Foundation classroom programme in Liluah, Howrah. Enquire about subjects, duration, admission and fees."
  }
}
JSON
        , true, 512, JSON_THROW_ON_ERROR);

        DB::transaction(function () use ($courses) {
            foreach ($courses as $slug => $defaults) {
                $row = DB::table('batches')->where('slug', $slug)->lockForUpdate()->first();
                if ($row) {
                    $current = json_decode($row->content, true, 512, JSON_THROW_ON_ERROR);
                    // Existing approved content, fees, hours and publication status win.
                    $merged = $current + $defaults;
                    if ($merged !== $current) {
                        DB::table('batches')->where('id', $row->id)->update([
                            'content' => json_encode($merged, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                            'updated_at' => now(),
                        ]);
                    }
                    $this->command?->info("Preserved existing course: {$slug}");
                } else {
                    $defaults += ['fee' => '', 'fees' => [], 'installments' => []];
                    DB::table('batches')->insert([
                        'slug' => $slug,
                        'content' => json_encode($defaults, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                        'active' => 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    $this->command?->info("Created draft: {$slug}");
                }
            }
        });
    }
}
