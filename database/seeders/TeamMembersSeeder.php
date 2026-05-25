<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TeamMembersSeeder extends Seeder
{
    public function run()
    {
        if (TeamMember::count() > 0) {
            return;
        }

        $items = [
            [
                'full_name_en' => 'Dina Nader Abu Amra',
                'full_name_ar' => 'دينا نادر أبو عمرة',
                'role_en' => 'Founder & Director',
                'role_ar' => 'المؤسِّسة والمديرة التنفيذية',
                'description_en' => 'Dina founded Hand of Goodness in July 2024 during the war in Gaza, transforming a grassroots volunteer effort into a registered humanitarian organization. She has a background in emergency nursing and humanitarian training, with experience in direct response and community coordination. Dina oversees leadership, program direction, and ethical standards with a focus on dignity, transparency, and community-led action.',
                'description_ar' => 'وضعت دينا حجر الأساس لـ هاند چودنس (يد الخير) في يوليو 2024، في ذروة الحرب على غزة، حيث استطاعت بحنكتها تحويل مبادرة تطوعية شعبية إلى منظمة إنسانية مسجلة ومنظمة. تستند دينا إلى خلفية علمية متينة في تمريض الإسعاف والطوارئ والتدريب الإنساني، وتمتلك خبرة ميدانية واسعة في الاستجابة المباشرة للأزمات وتنسيق الجهود المجتمعية. تتولى دينا مهام القيادة والتوجيه وإرساء المعايير الأخلاقية، مع تركيز راسخ على الكرامة، والشفافية، والعمل الذي ينبع من المجتمع وإليه.',
                'member_type' => 'CORE_TEAM', 'type_en' => 'Core Team', 'type_ar' => 'الفريق الأساسي: قيادة بروح المسؤولية',
            ],
            [
                'full_name_en' => 'Nasser Al-Ayadi',
                'full_name_ar' => 'ناصر العايدي',
                'role_en' => 'Deputy Director & Public Relations',
                'role_ar' => 'نائب المدير ومسؤول العلاقات العامة',
                'description_en' => 'Nasser facilitates organizational coordination, partnerships, and public engagement. His expertise includes emergency response, data coordination, and media-related activities. He enhances communication and collaboration, emphasizing professionalism, transparency, and accountability.',
                'description_ar' => 'يقود ناصر جهود التنسيق التنظيمي وبناء الشراكات الاستراتيجية، مشكّلًا حلقة الوصل بين المؤسسة والجمهور والجهات الداعمة. تتركز خبراته في إدارة الاستجابة للطوارئ، وتنسيق البيانات، والإعلام الإنساني. يعمل ناصر على تعزيز قنوات التواصل والتعاون بروح مهنية عالية، مؤمنًا بأن الشفافية والمساءلة هما الركيزتان الأساسيتان لبناء الثقة واستدامة العطاء.',
                'member_type' => 'CORE_TEAM', 'type_en' => 'Core Team', 'type_ar' => 'الفريق الأساسي: قيادة بروح المسؤولية',
            ],
            [
                'full_name_en' => 'Omayya Abu Zaiter',
                'full_name_ar' => 'أمية أبو زعيتر',
                'role_en' => 'Education & Community Support',
                'role_ar' => 'مسؤولة التعليم والدعم المجتمعي',
                'description_en' => 'Omayya has over twenty years of experience in early childhood education and community support. She collaborates closely with children and families through educational activities, psychosocial support, and community outreach. Her work demonstrates a deep commitment to learning, care, and the well-being of the community.',
                'description_ar' => 'تُسخّر أمية خبرة تزيد عن عشرين عامًا في مجال التعليم في مرحلة الطفولة المبكرة والدعم المجتمعي لخدمة أهداف المؤسسة. تعمل أمية عن قرب مع الأطفال والعائلات، حيث تقود الأنشطة التعليمية وجلسات الدعم النفسي والاجتماعي، وتدير قنوات التواصل المجتمعي بمهارة عالية. يعكس عملها التزامًا عميقًا بقيم التعلم، وبناء بيئة آمنة تضمن رفاه المجتمع واستقرار أفراده.',
                'member_type' => 'CORE_TEAM', 'type_en' => 'Core Team', 'type_ar' => 'الفريق الأساسي: قيادة بروح المسؤولية',
            ],
            [
                'full_name_en' => 'Fadi Al-Saadi',
                'full_name_ar' => 'فادي السعدي',
                'role_en' => "Children's Activities & Community Engagement",
                'role_ar' => 'مسؤول أنشطة الأطفال والتفاعل المجتمعي',
                'description_en' => 'Fadi supports programs focused on children, including recreational activities, art, and community events. With a background in design and creative engagement, he helps create supportive and engaging environments for children.',
                'description_ar' => 'يتولى فادي مهام تصميم وإدارة البرامج المخصصة للأطفال، بما تشمله من أنشطة ترفيهية وفنية وفعاليات مجتمعية مبتكرة. بفضل خلفيته في التصميم والتفاعل الإبداعي، يساهم فادي في خلق بيئات داعمة وجاذبة، تمنح الأطفال مساحة للتعبير عن أنفسهم وتساعدهم على تجاوز التحديات من خلال أدوات الفن واللعب.',
                'member_type' => 'CORE_TEAM', 'type_en' => 'Core Team', 'type_ar' => 'الفريق الأساسي: قيادة بروح المسؤولية',
            ],
            [
                'full_name_en' => 'Anas Abu Al-Ouf',
                'full_name_ar' => 'أنس أبو العوف',
                'role_en' => 'Projects Coordination & Media Support',
                'role_ar' => 'تنسيق المشاريع والدعم الإعلامي',
                'description_en' => 'Anas is involved in implementing projects, coordinating activities, and raising awareness. His experience includes media, project execution, and community programs. He plays a key role in organizing relief efforts, emphasizing teamwork, credibility, and service.',
                'description_ar' => 'يؤدي أنس دورًا محوريًا في تحويل خطط المشاريع إلى واقع ملموس، من خلال تنسيق الأنشطة الميدانية ورفع مستوى الوعي المجتمعي ببرامج المؤسسة. تستند خبرته إلى مزيج من العمل الإعلامي وإدارة البرامج المجتمعية؛ حيث يشرف على تنظيم جهود الإغاثة بروح الفريق، مع التزام صارم بـالمصداقية العالية وتفانٍ مستمر في خدمة الناس.',
                'member_type' => 'CORE_TEAM', 'type_en' => 'Core Team', 'type_ar' => 'الفريق الأساسي: قيادة بروح المسؤولية',
            ],
            [
                'full_name_en' => 'Ammar Masmah',
                'full_name_ar' => 'عمار مسمح',
                'role_en' => 'Media & Documentation',
                'role_ar' => 'مسؤول الإعلام والتوثيق',
                'description_en' => 'Ammar specializes in photography and visual documentation for programs and activities. He honed his skills through training and practical experience during the war, contributing to responsible storytelling that honors privacy and dignity.',
                'description_ar' => 'يتخصص عمار في صياغة الرواية البصرية للمؤسسة من خلال التصوير والتوثيق الفوتوغرافي والسينمائي. صقل عمار مهاراته من خلال التجربة العملية القاسية خلال الحرب، وهو ما جعله يتبنى منهجًا في التوثيق يجمع بين الاحترافية الفنية وبين السرد المسؤول الذي يراعي خصوصية العائلات ويضع كرامتها فوق كل اعتبار.',
                'member_type' => 'CORE_TEAM', 'type_en' => 'Core Team', 'type_ar' => 'الفريق الأساسي: قيادة بروح المسؤولية',
            ],
            [
                'full_name_en' => 'Mohammad Ghaith Saqallah',
                'full_name_ar' => 'محمد غيث سقا الله',
                'role_en' => 'Technical Support',
                'role_ar' => 'مسؤول الدعم التقني',
                'description_en' => 'Mohammad assists with technical and digital tasks for the organization. With a background in web studies and practical experience, he provides operational support as required.',
                'description_ar' => 'يتولى محمد إدارة الجوانب التقنية والرقمية التي تضمن استمرارية العمليات التشغيلية للمنظمة. بفضل خلفيته الأكاديمية في دراسات الويب وخبرته التقنية، يقدم محمداً دعمًا تقنيًا متكاملاً يسهم في تعزيز البنية الرقمية لـ هاند چودنس (يد الخير)، مما يسهل وصول رسالتنا إلى العالم بكفاءة ووضوح.',
                'member_type' => 'CORE_TEAM', 'type_en' => 'Core Team', 'type_ar' => 'الفريق الأساسي: قيادة بروح المسؤولية',
            ],
            [
                'full_name_en' => 'Ibrahim Abu Huweidi',
                'full_name_ar' => 'إبراهيم أبو هويدي',
                'role_en' => 'Volunteer',
                'role_ar' => 'متطوع',
                'description_en' => 'Ibrahim is a university architecture student with a strong interest in community service and creative expression. He contributes through teamwork and engagement, supporting initiatives that serve people with dignity.',
                'description_ar' => 'إبراهيم طالب في كلية الهندسة المعمارية، يجمع بين الرؤية الهندسية والشغف العميق بخدمة المجتمع والتعبير الإبداعي. يساهم إبراهيم بفاعلية في العمل الميداني، ويشارك في المبادرات التي تهدف إلى صون كرامة الناس وتقديم الدعم لهم.',
                'member_type' => 'VOLUNTEER', 'type_en' => 'Volunteers', 'type_ar' => 'سفراء العطاء - المتطوعون',
            ],
            [
                'full_name_en' => 'Mohammad Omari',
                'full_name_ar' => 'محمد عمري',
                'role_en' => 'Volunteer',
                'role_ar' => 'متطوع',
                'description_en' => 'Mohammad is a university student majoring in Computer Information Systems and has experience in charitable work and community activities. He actively supports humanitarian efforts through effective coordination, clear communication, and teamwork.',
                'description_ar' => 'محمد طالب في تخصص نظم معلومات الحاسوب، ولديه خبرة تراكمية في العمل الخيري والأنشطة المجتمعية. يدعم محمد الجهود الإنسانية من خلال مهاراته في التنسيق الفعّال، والتواصل الواضح، وروح الفريق التي تضفي حيويةً وتنظيمًا على مهامنا الميدانية.',
                'member_type' => 'VOLUNTEER', 'type_en' => 'Volunteers', 'type_ar' => 'سفراء العطاء - المتطوعون',
            ],
        ];

        TeamMember::insert(array_map(function ($item) {
            return $item + [
                'id' => (string) Str::uuid(),
                'image' => '/images/team/placeholder.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }, $items));
    }
}
