--
-- PostgreSQL database dump
--

-- Dumped from database version 15.2
-- Dumped by pg_dump version 15.2

-- Started on 2026-05-07 11:44:13

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

--
-- TOC entry 3412 (class 1262 OID 350129)
-- Name: gaza_db; Type: DATABASE; Schema: -; Owner: postgres
--

CREATE DATABASE gaza_db WITH TEMPLATE = template0 ENCODING = 'UTF8' LOCALE_PROVIDER = libc LOCALE = 'French_Tunisia.1252';


ALTER DATABASE gaza_db OWNER TO postgres;

\connect gaza_db

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

--
-- TOC entry 5 (class 2615 OID 350828)
-- Name: public; Type: SCHEMA; Schema: -; Owner: postgres
--

-- *not* creating schema, since initdb creates it


ALTER SCHEMA public OWNER TO postgres;

--
-- TOC entry 3413 (class 0 OID 0)
-- Dependencies: 5
-- Name: SCHEMA public; Type: COMMENT; Schema: -; Owner: postgres
--

COMMENT ON SCHEMA public IS '';


--
-- TOC entry 871 (class 1247 OID 350918)
-- Name: DonationStatus; Type: TYPE; Schema: public; Owner: postgres
--

CREATE TYPE public."DonationStatus" AS ENUM (
    'PENDING',
    'APPROVED',
    'REJECTED'
);


ALTER TYPE public."DonationStatus" OWNER TO postgres;

--
-- TOC entry 862 (class 1247 OID 350884)
-- Name: GalleryMediaType; Type: TYPE; Schema: public; Owner: postgres
--

CREATE TYPE public."GalleryMediaType" AS ENUM (
    'IMAGE',
    'VIDEO'
);


ALTER TYPE public."GalleryMediaType" OWNER TO postgres;

--
-- TOC entry 847 (class 1247 OID 350839)
-- Name: TeamMemberType; Type: TYPE; Schema: public; Owner: postgres
--

CREATE TYPE public."TeamMemberType" AS ENUM (
    'CORE_TEAM',
    'VOLUNTEER'
);


ALTER TYPE public."TeamMemberType" OWNER TO postgres;

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- TOC entry 217 (class 1259 OID 350860)
-- Name: Campaign; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public."Campaign" (
    id text NOT NULL,
    "createdAt" timestamp(3) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    "updatedAt" timestamp(3) without time zone NOT NULL,
    beneficiaries integer,
    "coverImage" text NOT NULL,
    "ctaTextAr" text NOT NULL,
    "ctaTextEn" text NOT NULL,
    "descriptionAr" text NOT NULL,
    "descriptionEn" text NOT NULL,
    "endDate" timestamp(3) without time zone,
    "goalAmount" double precision,
    "isActive" boolean DEFAULT true NOT NULL,
    location text,
    "locationAr" text,
    "longDescriptionAr" text,
    "longDescriptionEn" text,
    "order" integer DEFAULT 0 NOT NULL,
    "raisedAmount" double precision DEFAULT 0,
    "startDate" timestamp(3) without time zone,
    "titleAr" text NOT NULL,
    "titleEn" text NOT NULL,
    volunteers integer
);


ALTER TABLE public."Campaign" OWNER TO postgres;

--
-- TOC entry 220 (class 1259 OID 350902)
-- Name: CampaignImage; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public."CampaignImage" (
    id text NOT NULL,
    "campaignId" text NOT NULL,
    "imagePath" text NOT NULL,
    "order" integer DEFAULT 0 NOT NULL,
    "createdAt" timestamp(3) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    "updatedAt" timestamp(3) without time zone NOT NULL
);


ALTER TABLE public."CampaignImage" OWNER TO postgres;

--
-- TOC entry 221 (class 1259 OID 350925)
-- Name: Donation; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public."Donation" (
    id text NOT NULL,
    "campaignId" text,
    "paymentMethod" text NOT NULL,
    "receiptImagePath" text NOT NULL,
    amount text NOT NULL,
    "fullName" text NOT NULL,
    email text NOT NULL,
    "isZakat" boolean DEFAULT false NOT NULL,
    status public."DonationStatus" DEFAULT 'PENDING'::public."DonationStatus" NOT NULL,
    "createdAt" timestamp(3) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    "updatedAt" timestamp(3) without time zone NOT NULL,
    phone text,
    country text
);


ALTER TABLE public."Donation" OWNER TO postgres;

--
-- TOC entry 219 (class 1259 OID 350889)
-- Name: Gallery; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public."Gallery" (
    id text NOT NULL,
    "mediaType" public."GalleryMediaType" DEFAULT 'IMAGE'::public."GalleryMediaType" NOT NULL,
    url text NOT NULL,
    "titleEn" text,
    "titleAr" text,
    "descriptionEn" text,
    "descriptionAr" text,
    "order" integer DEFAULT 0 NOT NULL,
    "createdAt" timestamp(3) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    "updatedAt" timestamp(3) without time zone NOT NULL
);


ALTER TABLE public."Gallery" OWNER TO postgres;

--
-- TOC entry 218 (class 1259 OID 350869)
-- Name: Settings; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public."Settings" (
    id text NOT NULL,
    "organizationName" text DEFAULT 'Hand of Goodness'::text NOT NULL,
    email text DEFAULT 'handgoodness1@gmail.com'::text NOT NULL,
    phone text DEFAULT '+972 56-709-0719'::text NOT NULL,
    whatsapp text DEFAULT '+972 56-709-0719'::text NOT NULL,
    location text DEFAULT 'Gaza, Palestine'::text NOT NULL,
    "locationAr" text DEFAULT 'غزة، فلسطين'::text NOT NULL,
    website text,
    facebook text,
    twitter text,
    instagram text,
    linkedin text,
    youtube text,
    tiktok text,
    "createdAt" timestamp(3) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    "updatedAt" timestamp(3) without time zone NOT NULL
);


ALTER TABLE public."Settings" OWNER TO postgres;

--
-- TOC entry 216 (class 1259 OID 350851)
-- Name: TeamMember; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public."TeamMember" (
    id text NOT NULL,
    "fullNameEn" text NOT NULL,
    "fullNameAr" text NOT NULL,
    "descriptionEn" text NOT NULL,
    "descriptionAr" text NOT NULL,
    "roleEn" text,
    "roleAr" text,
    "memberType" public."TeamMemberType" DEFAULT 'CORE_TEAM'::public."TeamMemberType" NOT NULL,
    "typeEn" text NOT NULL,
    "typeAr" text NOT NULL,
    image text,
    "createdAt" timestamp(3) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    "updatedAt" timestamp(3) without time zone NOT NULL
);


ALTER TABLE public."TeamMember" OWNER TO postgres;

--
-- TOC entry 215 (class 1259 OID 350843)
-- Name: User; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public."User" (
    id text NOT NULL,
    email text NOT NULL,
    name text,
    password text NOT NULL,
    "createdAt" timestamp(3) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    "updatedAt" timestamp(3) without time zone NOT NULL
);


ALTER TABLE public."User" OWNER TO postgres;

--
-- TOC entry 214 (class 1259 OID 350829)
-- Name: _prisma_migrations; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public._prisma_migrations (
    id character varying(36) NOT NULL,
    checksum character varying(64) NOT NULL,
    finished_at timestamp with time zone,
    migration_name character varying(255) NOT NULL,
    logs text,
    rolled_back_at timestamp with time zone,
    started_at timestamp with time zone DEFAULT now() NOT NULL,
    applied_steps_count integer DEFAULT 0 NOT NULL
);


ALTER TABLE public._prisma_migrations OWNER TO postgres;

--
-- TOC entry 3402 (class 0 OID 350860)
-- Dependencies: 217
-- Data for Name: Campaign; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public."Campaign" (id, "createdAt", "updatedAt", beneficiaries, "coverImage", "ctaTextAr", "ctaTextEn", "descriptionAr", "descriptionEn", "endDate", "goalAmount", "isActive", location, "locationAr", "longDescriptionAr", "longDescriptionEn", "order", "raisedAmount", "startDate", "titleAr", "titleEn", volunteers) VALUES ('cmmcil267000rthpg0tw97nhp', '2026-03-04 20:53:51.275', '2026-03-04 20:59:08.974', NULL, '/uploads/1772657933369-1727608211168.jpg', 'كُن سنداً لأطفال غزة', 'Support Children''s Well-Being', 'تكرّس حملة أجيال غزة جهودها لمساندة أطفالنا في مواجهة آثار الحرب، من خلال تقديم الرعاية النفسية والاجتماعية والتعليمية.', 'The Gaza Generations Campaign supports children affected by war through psychosocial care and education, helping protect their emotional well-being and learning continuity.', NULL, NULL, true, NULL, NULL, 'تكرّس حملة أجيال غزة جهودها لمساندة أطفالنا في مواجهة آثار الحرب، من خلال تقديم الرعاية النفسية والاجتماعية والتعليمية التي تضمن حماية سلامتهم العاطفية واستمرار مسيرتهم المعرفية. نستهدف الأطفال من مختلف الفئات العمرية الذين واجهوا ظروفًا قاسية وضغوطًا استثنائية. نعمل على توفير المستلزمات التعليمية، وتنظيم الأنشطة الهادفة، وتهيئة مساحات آمنة للعب، بالإضافة إلى جلسات دعم نفسي متخصصة في بيئاتٍ تحتضن براءتهم. إنّ الاستثمار في أطفالنا اليوم هو الضمانة الوحيدة لحماية مستقبل غزة غدًا.', 'The Gaza Generations Campaign supports children affected by war through psychosocial care and education, helping protect their emotional well-being and learning continuity. It serves children of different ages who have experienced disruption and stress. Support includes educational materials, structured activities, play, and psychosocial sessions delivered in safe environments. Investing in children today safeguards Gaza''s future tomorrow. This project reflects dignity by treating children not as victims, but as learners and individuals deserving care, stability, and growth.', 2, NULL, NULL, 'حملة أجيال غزة', 'Gaza Generations Campaign (Ajeal Gaza)', NULL);
INSERT INTO public."Campaign" (id, "createdAt", "updatedAt", beneficiaries, "coverImage", "ctaTextAr", "ctaTextEn", "descriptionAr", "descriptionEn", "endDate", "goalAmount", "isActive", location, "locationAr", "longDescriptionAr", "longDescriptionEn", "order", "raisedAmount", "startDate", "titleAr", "titleEn", volunteers) VALUES ('cmmcil267000sthpgfae6om35', '2026-03-04 20:53:51.275', '2026-03-04 20:59:30.965', NULL, '/uploads/1772657957627-IMG-20250809-WA0072.jpg', 'كُُن عونًا لأصحاب الهمم', 'Support Inclusive Care', 'تُقدم هذه الحملة دعمًا شاملًا يضع احتياجات الأطفال والبالغين من ذوي الإعاقة في قلب اهتماماته.', 'This campaign provides inclusive, dignity-centered support for children and adults with physical or intellectual disabilities.', NULL, NULL, true, NULL, NULL, 'تُقدم هذه الحملة دعمًا شاملًا يضع احتياجات الأطفال والبالغين من ذوي الإعاقة (الجسدية والذهنية) في قلب اهتماماته، بأسلوبٍ يصون كرامتهم ويراعي خصوصيتهم. تأتي هذه المبادرة استجابةً للتحديات المضاعفة التي تواجهها هذه الفئة تحديدًا خلال الأزمات والحروب. نعمل على توفير الأدوات المساعدة على الحركة، ومستلزمات إعادة التأهيل، بالإضافة إلى برامج دعم نفسي واجتماعي مُصممة خصيصًا لتناسب احتياج كل حالة على حدة.', 'This campaign provides inclusive, dignity-centered support for children and adults with physical or intellectual disabilities. It responds to the heightened vulnerability people with disabilities face during crises. Support includes mobility aids, rehabilitation supplies, and psychosocial and social assistance tailored to individual needs. People with disabilities are often the most overlooked in emergencies, yet they deserve care and inclusion. Donor support enables greater independence, access, and dignity in daily life.', 3, NULL, NULL, 'حملة دعم الأشخاص ذوي الإعاقة', 'Support for People with Disabilities Campaign', NULL);
INSERT INTO public."Campaign" (id, "createdAt", "updatedAt", beneficiaries, "coverImage", "ctaTextAr", "ctaTextEn", "descriptionAr", "descriptionEn", "endDate", "goalAmount", "isActive", location, "locationAr", "longDescriptionAr", "longDescriptionEn", "order", "raisedAmount", "startDate", "titleAr", "titleEn", volunteers) VALUES ('cmmcil267000tthpggsmzbesu', '2026-03-04 20:53:51.275', '2026-03-04 20:59:51.408', NULL, '/uploads/1772657979677-IMG-20250809-WA0091.jpg', 'ادعم استدامة العمل الإنساني', 'Sustain Humanitarian Response', 'تركز هذه الحملة على تعزيز جاهزية فرقنا الميدانية ورفع كفاءتها، لضمان تقديم خدمات إنسانية تتسم بالمسؤولية والاحترافية.', 'This campaign strengthens the capacity and effectiveness of humanitarian field teams to ensure responsible and consistent service delivery.', NULL, NULL, true, NULL, NULL, 'تركز هذه الحملة على تعزيز جاهزية فرقنا الميدانية ورفع كفاءتها، لضمان تقديم خدمات إنسانية تتسم بالمسؤولية والاحترافية. نحن نؤمن أن دعم فريق هاند چودنس (يد الخير) والمتطوعين المرابطين على الأرض هو المحرك الأساسي لنجاح مهامنا. يشمل الدعم توفير برامج تدريبية متخصصة، وتأمين أدوات العمل والموارد اللوجستية الضرورية التي تمكّن فرقنا من الاستجابة السريعة وبأعلى معايير الجودة الميدانية.', 'This campaign strengthens the capacity and effectiveness of humanitarian field teams to ensure responsible and consistent service delivery. It supports the Hand of Goodness field team and community volunteers working on the ground. Support includes training, work tools, and logistical resources that enable teams to respond efficiently and professionally. A prepared and supported team ensures wider reach, accountability, and continuity of humanitarian work. Donor contributions help sustain long-term impact and responsible operations.', 4, NULL, NULL, 'حملة تطوير فريق العمل', 'Team Development Campaign', NULL);
INSERT INTO public."Campaign" (id, "createdAt", "updatedAt", beneficiaries, "coverImage", "ctaTextAr", "ctaTextEn", "descriptionAr", "descriptionEn", "endDate", "goalAmount", "isActive", location, "locationAr", "longDescriptionAr", "longDescriptionEn", "order", "raisedAmount", "startDate", "titleAr", "titleEn", volunteers) VALUES ('cmmcil267000vthpgbm61isyl', '2026-03-04 20:53:51.275', '2026-03-04 21:00:34.849', NULL, '/uploads/1772658022863-1727608211225.jpg', 'شاركهم بركة الإفطار', 'Give an Iftar Meal', 'حملة موسمية تهدف إلى توفير وجبات إفطار كريمة للعائلات والأفراد خلال شهر رمضان المبارك.', 'This seasonal campaign provides dignified iftar meals to families and individuals during the month of Ramadan.', NULL, NULL, true, NULL, NULL, 'حملة موسمية تهدف إلى توفير وجبات إفطار كريمة للعائلات والأفراد خلال شهر رمضان المبارك. نولي اهتمامًا خاصًا بالعائلات المتعففة، والنازحين في المخيمات، وكبار السن، لنشاركهم بركة الشهر وفضله. تتضمن الحملة تقديم وجبات متكاملة واحتياجات غذائية رمضانية، يتم إعدادها وتوزيعها بأسلوب يملؤه الاحترام والتقدير.', 'This seasonal campaign provides dignified iftar meals to families and individuals during the month of Ramadan. It serves families in need, displaced people, and the elderly. Support includes prepared meals and food essentials distributed respectfully. Sharing iftar reflects solidarity, compassion, and community care during a spiritually significant time. Donor contributions help create moments of warmth and connection amid hardship.', 6, NULL, NULL, 'حملة إفطار الصائمين (في رمضان)', 'Iftar for Fasting People (in Ramadan)', NULL);
INSERT INTO public."Campaign" (id, "createdAt", "updatedAt", beneficiaries, "coverImage", "ctaTextAr", "ctaTextEn", "descriptionAr", "descriptionEn", "endDate", "goalAmount", "isActive", location, "locationAr", "longDescriptionAr", "longDescriptionEn", "order", "raisedAmount", "startDate", "titleAr", "titleEn", volunteers) VALUES ('cmmcil267000wthpg71kq6exe', '2026-03-04 20:53:51.275', '2026-03-04 21:01:01.455', NULL, '/uploads/1772658047860-WhatsApp-Image-2025-07-28-at-10.32.50_3b3b3077.jpg', 'ساهم بالكسوة والاحتياجات الأساسية', 'Support Clothing & Essentials', 'تؤمّن هذه الحملة الملابس الملائمة التي تقي الأطفال والعائلات قسوة المناخ، صيفًا وشتاءً.', 'This campaign provides appropriate clothing that protects against heat and cold while preserving dignity.', NULL, NULL, true, NULL, NULL, 'تؤمّن هذه الحملة الملابس الملائمة التي تقي الأطفال والعائلات قسوة المناخ، صيفًا وشتاءً، وتضمن لهم الظهور بمظهرٍ لائق يحفظ كرامتهم. نركز في هذه المبادرة على الأطفال والأسر المتعففة التي تعاني من شح الإمكانات. يشمل الدعم توفير ملابس جديدة، وأحذية، وأغطية (بطانيات) موسمية بجودة جيدة.', 'This campaign provides appropriate clothing that protects against heat and cold while preserving dignity. It serves children and families in need. Support includes new clothing, shoes, and seasonal blankets. Clothing is a basic yet often overlooked need, closely tied to dignity and self-respect. Donor support offers comfort, warmth, and a sense of care in difficult conditions.', 7, NULL, NULL, 'مشروع نسمات خير (كسوة الشتاء والصيف)', 'Nesmat Khair Project (Clothing Support)', NULL);
INSERT INTO public."Campaign" (id, "createdAt", "updatedAt", beneficiaries, "coverImage", "ctaTextAr", "ctaTextEn", "descriptionAr", "descriptionEn", "endDate", "goalAmount", "isActive", location, "locationAr", "longDescriptionAr", "longDescriptionEn", "order", "raisedAmount", "startDate", "titleAr", "titleEn", volunteers) VALUES ('cmmcil267000xthpgftq2bqkn', '2026-03-04 20:53:51.275', '2026-03-04 21:01:21.742', NULL, '/uploads/1772658070734-IMG-20250906-WA0020.jpg', 'شارك بوجبة كرامة', 'Provide a Dignity Meal', 'تكافح حملة وجبة الكرامة الجوع بشكل يومي ومباشر، من خلال توزيع الخبز الطازج أو تقديم وجبات ساخنة ومغذية.', 'The Dignity Meal Campaign provides daily nourishment through bread or hot meals for families experiencing hunger.', NULL, NULL, true, NULL, NULL, 'تكافح حملة وجبة الكرامة الجوع بشكل يومي ومباشر، من خلال توزيع الخبز الطازج أو تقديم وجبات ساخنة ومغذية للعائلات التي تفتقر لأدنى مقومات الأمن الغذائي. نولي الأولوية للنازحين في المخيمات وللعائلات التي تعجز عن تأمين قوتها في ظل الظروف الراهنة.', 'The Dignity Meal Campaign provides daily nourishment through bread or hot meals for families experiencing hunger. It serves displaced families and those unable to secure food. Support includes bread distribution and freshly prepared meals using available resources. Hunger affects dignity before it affects the body, and access to food should never compromise self-respect. Donor contributions ensure that families receive filling meals delivered with care.', 8, NULL, NULL, 'حملة وجبة الكرامة (تأمين خبز/وجبات ساخنة)', 'Dignity Meal Campaign (Bread/Hot Meals)', NULL);
INSERT INTO public."Campaign" (id, "createdAt", "updatedAt", beneficiaries, "coverImage", "ctaTextAr", "ctaTextEn", "descriptionAr", "descriptionEn", "endDate", "goalAmount", "isActive", location, "locationAr", "longDescriptionAr", "longDescriptionEn", "order", "raisedAmount", "startDate", "titleAr", "titleEn", volunteers) VALUES ('cmmcil267000ythpgsxpcibiy', '2026-03-04 20:53:51.275', '2026-03-04 21:01:41.276', NULL, '/uploads/1772658091414-IMG-20250809-WA0078.jpg', 'كُن سبباً في ابتسامتهم', 'Bring Joy to Children', 'تكرس هذه الحملة جهودها لترميم أرواح الأطفال المثقلة بالهموم، وإعادة بهجة الطفولة المسلوبة في مخيمات ومراكز النزوح.', 'This campaign focuses on restoring joy and emotional relief for children living in displacement settings.', NULL, NULL, true, NULL, NULL, 'تكرس هذه الحملة جهودها لترميم أرواح الأطفال المثقلة بالهموم، وإعادة بهجة الطفولة المسلوبة في مخيمات ومراكز النزوح. نؤمن أن انتزاع الضحكة من قلب الأزمة هو انتصار للأمل، وحق لا يقل أهمية عن الغذاء والكساء. يشمل الدعم توزيع ألعاب وهدايا رمزية، وتنظيم أنشطة ترفيهية وتفريغية هادفة تحت إشراف متخصصين.', 'This campaign focuses on restoring joy and emotional relief for children living in displacement settings. It serves children across different displacement areas. Support includes games, small gifts, and organized recreational activities. Play and laughter are essential for psychological healing and should not be postponed. Donor support helps create positive memories and emotional relief for children amid uncertainty.', 9, NULL, NULL, 'حملة "ابتسامتهم واجبنا" (دعم نفسي وترفيهي)', '"Their Smile Is Our Duty" Campaign', NULL);
INSERT INTO public."Campaign" (id, "createdAt", "updatedAt", beneficiaries, "coverImage", "ctaTextAr", "ctaTextEn", "descriptionAr", "descriptionEn", "endDate", "goalAmount", "isActive", location, "locationAr", "longDescriptionAr", "longDescriptionEn", "order", "raisedAmount", "startDate", "titleAr", "titleEn", volunteers) VALUES ('cmmcil266000qthpgtb5aywbx', '2026-03-04 20:53:51.275', '2026-03-04 20:58:46.868', NULL, '/uploads/1772657911029-1727608211439.jpg', 'ساهم في توفير سكن كريم', 'Support Shelter & Housing', 'تهدف هذه الحملة إلى توفير مأوى مؤقت، آمن ومتين، للعائلات التي فقدت بيوتها، سعيًا لاستعادة استقرارها، وخصوصيتها، وشعورها بالأمان المفقود.', 'This campaign provides safe, durable temporary shelter for families who have lost their homes, helping them regain stability, privacy, and a sense of safety.', NULL, NULL, true, NULL, NULL, 'تهدف هذه الحملة إلى توفير مأوى مؤقت، آمن ومتين، للعائلات التي فقدت بيوتها، سعيًا لاستعادة استقرارها، وخصوصيتها، وشعورها بالأمان المفقود. نولي الأولوية القصوى للعائلات الأكثر تضررًا، ولاسيما تلك التي تضم أطفالاً، أو كبار سن، أو ذوي احتياجات خاصة. نعتمد في تنفيذ الحملة على وحدات سكنية خشبية (كرفانات) صُنعت بأيدٍ محلية، وصُممت بعناية لتشمل تقنيات العزل والحماية التي تقي العائلات قسوة الشتاء والأمطار، ولتكون حلًا مستدامًا يصمد لسنوات. إن المسكن الآمن حق إنساني أصيل، لذا فإن استبدال الخيام المتهالكة بسكن كريم ليس مجرد حماية جسدية، بل هو إعادة للطمأنينة النفسية للعائلات وهي تخطو أولى خطواتها نحو إعادة بناء حياتها.', 'This campaign provides safe, durable temporary shelter for families who have lost their homes, helping them regain stability, privacy, and a sense of safety. It serves families affected by bombardment, particularly households with children, elderly members, or people with disabilities. Support includes locally built wooden caravans designed with protective techniques and insulation that withstand rain and harsh weather, offering use that can last for years. Shelter is a basic human right, and replacing unsafe tents with dignified housing provides both physical protection and psychological reassurance for families rebuilding their lives.', 1, NULL, NULL, 'حملة ترميم البيوت (كرفانات مصنوعة محليًا في غزة)', 'Home Restoration Campaign (Gaza-Made Caravans)', NULL);
INSERT INTO public."Campaign" (id, "createdAt", "updatedAt", beneficiaries, "coverImage", "ctaTextAr", "ctaTextEn", "descriptionAr", "descriptionEn", "endDate", "goalAmount", "isActive", location, "locationAr", "longDescriptionAr", "longDescriptionEn", "order", "raisedAmount", "startDate", "titleAr", "titleEn", volunteers) VALUES ('cmmcil2670010thpg2kgauzk7', '2026-03-04 20:53:51.275', '2026-03-04 21:02:25.158', NULL, '/uploads/1772658134716-IMG-20250809-WA0063.jpg', 'استثمر في مستقبلهم الدراسي', 'Support Education', 'تأتي هذه الحملة كاستجابة ملحة لضمان استمرارية التعليم رغم قسوة الظروف.', 'This campaign ensures continuity of education despite challenging circumstances.', NULL, NULL, true, NULL, NULL, 'تأتي هذه الحملة كاستجابة ملحة لضمان استمرارية التعليم رغم قسوة الظروف، وإيمانًا بأن انقطاع التعليم هو ضياع للمستقبل. نستهدف طلبة المدارس والجامعات الذين تعطلت مسيرتهم الأكاديمية، لنعيد إليهم الأمل في العودة إلى مقاعد المعرفة.', 'This campaign ensures continuity of education despite challenging circumstances. It serves school and university students whose learning has been disrupted. Support includes stationery, school bags, and educational supplies. Education remains one of the strongest tools for resilience and future recovery. Donor contributions help protect learning and invest in the next generation.', 11, NULL, NULL, 'حملة "لهم الحق في التعلم"', '"They Have the Right to Learn" Campaign', NULL);
INSERT INTO public."Campaign" (id, "createdAt", "updatedAt", beneficiaries, "coverImage", "ctaTextAr", "ctaTextEn", "descriptionAr", "descriptionEn", "endDate", "goalAmount", "isActive", location, "locationAr", "longDescriptionAr", "longDescriptionEn", "order", "raisedAmount", "startDate", "titleAr", "titleEn", volunteers) VALUES ('cmmcil2670012thpgzehpehrl', '2026-03-04 20:53:51.275', '2026-03-04 21:02:57.089', NULL, '/uploads/1772658167847-IMG-20250830-WA0031.jpg', 'ادعم الوصول إلى مياه نظيفة', 'Support Clean Water Access', 'تستجيب حملة سقيا الماء للأزمة المتفاقمة في المياه، وتهدف إلى توفير مياه شرب نظيفة وآمنة للعائلات.', 'This campaign aims to provide clean and safe drinking water to families in areas facing water scarcity.', NULL, NULL, true, NULL, NULL, 'تستجيب حملة سقيا الماء للأزمة المتفاقمة في المياه، وتهدف إلى توفير مياه شرب نظيفة وآمنة للعائلات في المناطق التي تعاني شحًا حادًا ومخاطر صحية متزايدة. نتحرك لنصل إلى المجتمعات الأكثر تضررًا ونكفل حقهم في الوصول إلى أهم مقومات الحياة.', 'This campaign aims to provide clean and safe drinking water to families in areas facing water scarcity. It supports communities that are experiencing severe water shortages. The assistance includes water trucking, filtration, rehabilitation of existing wells, and the implementation of new water access solutions. Water is essential for life, and the lack of access poses immediate health risks. Donor contributions help fulfill this fundamental human need and safeguard health and dignity.', 13, NULL, NULL, 'حملة سُقيا الماء (تأمين المياه الصالحة للشرب وإعادة تأهيل الآبار)', 'Water Access Campaign (Emergency Water & Well Rehabilitation)', NULL);
INSERT INTO public."Campaign" (id, "createdAt", "updatedAt", beneficiaries, "coverImage", "ctaTextAr", "ctaTextEn", "descriptionAr", "descriptionEn", "endDate", "goalAmount", "isActive", location, "locationAr", "longDescriptionAr", "longDescriptionEn", "order", "raisedAmount", "startDate", "titleAr", "titleEn", volunteers) VALUES ('cmmcil267000uthpg7ak69kqz', '2026-03-04 20:53:51.275', '2026-03-04 21:00:13.693', NULL, '/uploads/1772658003170-1727608212419.jpg', 'ساهم في تأمين قوتهم', 'Support Food Security', 'تكافح حملة الطرود الغذائية انعدام الأمن الغذائي بتوفير الاحتياجات التموينية الأساسية للعائلات التي تواجه نقصًا حادًا في الغذاء.', 'The Food Parcels Campaign addresses food insecurity by providing essential food supplies to families facing shortages.', NULL, NULL, true, NULL, NULL, 'تكافح حملة الطرود الغذائية انعدام الأمن الغذائي بتوفير الاحتياجات التموينية الأساسية للعائلات التي تواجه نقصًا حادًا في الغذاء. نستهدف الأسر الأكثر تضررًا من تبعات الحرب ومن اشتداد الأزمة الاقتصادية. نقدم طرودًا غذائية متكاملة تحتوي على المواد الأساسية التي تعين العائلات على تلبية احتياجاتها اليومية. إن الجوع لا ينتظر، وتأمين الغذاء هو الأولوية الإنسانية القصوى في وقت الأزمات.', 'The Food Parcels Campaign addresses food insecurity by providing essential food supplies to families facing shortages. It serves households most affected by war and economic disruption. Support includes basic food items that help families meet daily nutritional needs. Hunger cannot be delayed, and access to food remains a humanitarian priority. Donor support helps families maintain nourishment with dignity and reassurance.', 5, NULL, NULL, 'حملة الطرود الغذائية', 'Food Parcels Campaign', NULL);
INSERT INTO public."Campaign" (id, "createdAt", "updatedAt", beneficiaries, "coverImage", "ctaTextAr", "ctaTextEn", "descriptionAr", "descriptionEn", "endDate", "goalAmount", "isActive", location, "locationAr", "longDescriptionAr", "longDescriptionEn", "order", "raisedAmount", "startDate", "titleAr", "titleEn", volunteers) VALUES ('cmmcil267000zthpgs172wfi2', '2026-03-04 20:53:51.275', '2026-03-04 21:01:58.662', NULL, '/uploads/1772658109274-IMG-20250830-WA0001.jpg', 'اكفل يتيمًا', 'Sponsor an Orphan', 'يُعد برنامج الكفالة جسرًا يربط بين الأطفال الأيتام وبين الاستقرار والأمان الذي يطمحون إليه.', 'This program provides sustained care and stability for orphaned children.', NULL, NULL, true, NULL, NULL, 'يُعد برنامج الكفالة جسرًا يربط بين الأطفال الأيتام وبين الاستقرار والأمان الذي يطمحون إليه. نستهدف في هذا البرنامج الأطفال الذين فقدوا سندهم الأسري، لنوفر لهم رعاية مستمرةً تقيهم مرارة اليتم وتعينهم على مواجهة تحديات الحياة بروح أقوى.', 'This program provides sustained care and stability for orphaned children. It supports children who have lost parental support and face heightened vulnerability. Assistance includes educational, health, psychological, and basic living support. Orphaned children need consistent care and a sense of security. Donor sponsorship helps change the course of a child''s life through responsible, long-term support.', 10, NULL, NULL, 'برنامج كفالة ورعاية الأيتام', 'Orphan Sponsorship Program', NULL);
INSERT INTO public."Campaign" (id, "createdAt", "updatedAt", beneficiaries, "coverImage", "ctaTextAr", "ctaTextEn", "descriptionAr", "descriptionEn", "endDate", "goalAmount", "isActive", location, "locationAr", "longDescriptionAr", "longDescriptionEn", "order", "raisedAmount", "startDate", "titleAr", "titleEn", volunteers) VALUES ('cmmcil2670011thpgmoy4rj47', '2026-03-04 20:53:51.275', '2026-03-04 21:02:41.339', NULL, '/uploads/1772658152149-IMG-20250809-WA0108.jpg', 'مكّن شباب غزة من العمل والإنتاج', 'Empower Youth & Work', 'تأتي حملة إشارة أمل لتكسر العزلة المفروضة على شبابنا، من خلال توفير الوصول إلى مساحات عمل وتعلم مجهزة.', 'This campaign empowers youth by providing access to work and learning spaces despite electricity and internet disruptions.', NULL, NULL, true, NULL, NULL, 'تأتي حملة إشارة أمل لتكسر العزلة المفروضة على شبابنا، من خلال توفير الوصول إلى مساحات عمل وتعلم مجهزة، رغم انقطاع الكهرباء وضعف شبكات الإنترنت. نستهدف المبدعين المستقلين (Freelancers) وطلبة الجامعات الطامحين لاستكمال مسيرتهم المهنية والأكاديمية.', 'This campaign empowers youth by providing access to work and learning spaces despite electricity and internet disruptions. It serves freelancers and university students. Support includes internet access, electricity solutions, equipment, and shared workspaces. Empowerment offers dignity and opportunity beyond waiting for aid. Donor support opens doors to income, education, and self-reliance.', 12, NULL, NULL, 'حملة إشارة أمل (تمكين الشباب والعمل عن بعد)', 'A Sign of Hope (Isharat Amal) Campaign', NULL);


--
-- TOC entry 3405 (class 0 OID 350902)
-- Dependencies: 220
-- Data for Name: CampaignImage; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public."CampaignImage" (id, "campaignId", "imagePath", "order", "createdAt", "updatedAt") VALUES ('cmmcire8c0000thygnubrjm6h', 'cmmcil266000qthpgtb5aywbx', '/uploads/1772657916250-1727608211949.jpg', 0, '2026-03-04 20:58:46.86', '2026-03-04 20:58:46.86');
INSERT INTO public."CampaignImage" (id, "campaignId", "imagePath", "order", "createdAt", "updatedAt") VALUES ('cmmcire8c0001thygxgpryq7u', 'cmmcil266000qthpgtb5aywbx', '/uploads/1772657920986-1727608212248.jpg', 1, '2026-03-04 20:58:46.86', '2026-03-04 20:58:46.86');
INSERT INTO public."CampaignImage" (id, "campaignId", "imagePath", "order", "createdAt", "updatedAt") VALUES ('cmmcire8c0002thygxjjy6aw5', 'cmmcil266000qthpgtb5aywbx', '/uploads/1772657924440-1727608211359.jpg', 2, '2026-03-04 20:58:46.86', '2026-03-04 20:58:46.86');
INSERT INTO public."CampaignImage" (id, "campaignId", "imagePath", "order", "createdAt", "updatedAt") VALUES ('cmmcirvaj0003thygnbzbeiuk', 'cmmcil267000rthpg0tw97nhp', '/uploads/1772657939453-IMG-20250809-WA0089.jpg', 0, '2026-03-04 20:59:08.972', '2026-03-04 20:59:08.972');
INSERT INTO public."CampaignImage" (id, "campaignId", "imagePath", "order", "createdAt", "updatedAt") VALUES ('cmmcirvaj0004thygffgdye0n', 'cmmcil267000rthpg0tw97nhp', '/uploads/1772657943253-IMG-20250809-WA0109.jpg', 1, '2026-03-04 20:59:08.972', '2026-03-04 20:59:08.972');
INSERT INTO public."CampaignImage" (id, "campaignId", "imagePath", "order", "createdAt", "updatedAt") VALUES ('cmmcirvaj0005thygq06ctu5y', 'cmmcil267000rthpg0tw97nhp', '/uploads/1772657947234-IMG-20250830-WA0015.jpg', 2, '2026-03-04 20:59:08.972', '2026-03-04 20:59:08.972');
INSERT INTO public."CampaignImage" (id, "campaignId", "imagePath", "order", "createdAt", "updatedAt") VALUES ('cmmcisc8c0006thyga8rek1ty', 'cmmcil267000sthpgfae6om35', '/uploads/1772657963314-IMG-20250830-WA0031.jpg', 0, '2026-03-04 20:59:30.924', '2026-03-04 20:59:30.924');
INSERT INTO public."CampaignImage" (id, "campaignId", "imagePath", "order", "createdAt", "updatedAt") VALUES ('cmmcisc8c0007thyg4wkap5v4', 'cmmcil267000sthpgfae6om35', '/uploads/1772657967352-IMG-20250906-WA0038.jpg', 1, '2026-03-04 20:59:30.924', '2026-03-04 20:59:30.924');
INSERT INTO public."CampaignImage" (id, "campaignId", "imagePath", "order", "createdAt", "updatedAt") VALUES ('cmmciss190008thyg921z6z2t', 'cmmcil267000tthpggsmzbesu', '/uploads/1772657984858-IMG-20250809-WA0097.jpg', 0, '2026-03-04 20:59:51.406', '2026-03-04 20:59:51.406');
INSERT INTO public."CampaignImage" (id, "campaignId", "imagePath", "order", "createdAt", "updatedAt") VALUES ('cmmciss190009thygepkdl7cn', 'cmmcil267000tthpggsmzbesu', '/uploads/1772657988956-IMG-20250809-WA0092.jpg', 1, '2026-03-04 20:59:51.406', '2026-03-04 20:59:51.406');
INSERT INTO public."CampaignImage" (id, "campaignId", "imagePath", "order", "createdAt", "updatedAt") VALUES ('cmmcit978000athyg6dyg8pbv', 'cmmcil267000uthpg7ak69kqz', '/uploads/1772658007827-1727608211640.jpg', 0, '2026-03-04 21:00:13.653', '2026-03-04 21:00:13.653');
INSERT INTO public."CampaignImage" (id, "campaignId", "imagePath", "order", "createdAt", "updatedAt") VALUES ('cmmcit978000bthyg8cwz4p37', 'cmmcil267000uthpg7ak69kqz', '/uploads/1772658012019-IMG-20250809-WA0044.jpg', 1, '2026-03-04 21:00:13.653', '2026-03-04 21:00:13.653');
INSERT INTO public."CampaignImage" (id, "campaignId", "imagePath", "order", "createdAt", "updatedAt") VALUES ('cmmcitphs000cthyggsvvsj2g', 'cmmcil267000vthpgbm61isyl', '/uploads/1772658028307-IMG-20250809-WA0054.jpg', 0, '2026-03-04 21:00:34.769', '2026-03-04 21:00:34.769');
INSERT INTO public."CampaignImage" (id, "campaignId", "imagePath", "order", "createdAt", "updatedAt") VALUES ('cmmcitphs000dthygylg19odw', 'cmmcil267000vthpgbm61isyl', '/uploads/1772658032802-1727608211359.jpg', 1, '2026-03-04 21:00:34.769', '2026-03-04 21:00:34.769');
INSERT INTO public."CampaignImage" (id, "campaignId", "imagePath", "order", "createdAt", "updatedAt") VALUES ('cmmciua1z000ethygrolfvyvk', 'cmmcil267000wthpg71kq6exe', '/uploads/1772658054724-WhatsApp-Image-2025-07-28-at-10.32.50_3b3b3077.jpg', 0, '2026-03-04 21:01:01.415', '2026-03-04 21:01:01.415');
INSERT INTO public."CampaignImage" (id, "campaignId", "imagePath", "order", "createdAt", "updatedAt") VALUES ('cmmciua1z000fthyglbv5t9if', 'cmmcil267000wthpg71kq6exe', '/uploads/1772658058981-WhatsApp-Image-2025-07-28-at-10.32.50_abd89cae.jpg', 1, '2026-03-04 21:01:01.415', '2026-03-04 21:01:01.415');
INSERT INTO public."CampaignImage" (id, "campaignId", "imagePath", "order", "createdAt", "updatedAt") VALUES ('cmmciuppt000gthygcj7bb4xh', 'cmmcil267000xthpgftq2bqkn', '/uploads/1772658075416-IMG-20250830-WA0031.jpg', 0, '2026-03-04 21:01:21.714', '2026-03-04 21:01:21.714');
INSERT INTO public."CampaignImage" (id, "campaignId", "imagePath", "order", "createdAt", "updatedAt") VALUES ('cmmciuppt000hthyguaalpql1', 'cmmcil267000xthpgftq2bqkn', '/uploads/1772658079626-IMG-20250906-WA0019.jpg', 1, '2026-03-04 21:01:21.714', '2026-03-04 21:01:21.714');
INSERT INTO public."CampaignImage" (id, "campaignId", "imagePath", "order", "createdAt", "updatedAt") VALUES ('cmmciv4s4000ithyg4ck92ktl', 'cmmcil267000ythpgsxpcibiy', '/uploads/1772658096087-IMG-20250906-WA0019.jpg', 0, '2026-03-04 21:01:41.237', '2026-03-04 21:01:41.237');
INSERT INTO public."CampaignImage" (id, "campaignId", "imagePath", "order", "createdAt", "updatedAt") VALUES ('cmmciv4s5000jthygmcz37889', 'cmmcil267000ythpgsxpcibiy', '/uploads/1772658099502-IMG-20250809-WA0091.jpg', 1, '2026-03-04 21:01:41.237', '2026-03-04 21:01:41.237');
INSERT INTO public."CampaignImage" (id, "campaignId", "imagePath", "order", "createdAt", "updatedAt") VALUES ('cmmcivi6i000kthygdpmf759j', 'cmmcil267000zthpgs172wfi2', '/uploads/1772658113359-IMG-20250830-WA0016.jpg', 0, '2026-03-04 21:01:58.603', '2026-03-04 21:01:58.603');
INSERT INTO public."CampaignImage" (id, "campaignId", "imagePath", "order", "createdAt", "updatedAt") VALUES ('cmmcivi6i000lthyg02wdqfvg', 'cmmcil267000zthpgs172wfi2', '/uploads/1772658116951-IMG-20250830-WA0033.jpg', 1, '2026-03-04 21:01:58.603', '2026-03-04 21:01:58.603');
INSERT INTO public."CampaignImage" (id, "campaignId", "imagePath", "order", "createdAt", "updatedAt") VALUES ('cmmciw2o2000mthyga98gh4m1', 'cmmcil2670010thpg2kgauzk7', '/uploads/1772658139088-IMG-20250830-WA0033.jpg', 0, '2026-03-04 21:02:25.155', '2026-03-04 21:02:25.155');
INSERT INTO public."CampaignImage" (id, "campaignId", "imagePath", "order", "createdAt", "updatedAt") VALUES ('cmmciw2o2000nthygwpw3py0z', 'cmmcil2670010thpg2kgauzk7', '/uploads/1772658143268-IMG-20250809-WA0053.jpg', 1, '2026-03-04 21:02:25.155', '2026-03-04 21:02:25.155');
INSERT INTO public."CampaignImage" (id, "campaignId", "imagePath", "order", "createdAt", "updatedAt") VALUES ('cmmciwf5l000othygbora6am7', 'cmmcil2670011thpgmoy4rj47', '/uploads/1772658156186-IMG-20250809-WA0070.jpg', 0, '2026-03-04 21:02:41.338', '2026-03-04 21:02:41.338');
INSERT INTO public."CampaignImage" (id, "campaignId", "imagePath", "order", "createdAt", "updatedAt") VALUES ('cmmciwf5l000pthyg16xv60u7', 'cmmcil2670011thpgmoy4rj47', '/uploads/1772658159479-IMG-20250809-WA0092.jpg', 1, '2026-03-04 21:02:41.338', '2026-03-04 21:02:41.338');
INSERT INTO public."CampaignImage" (id, "campaignId", "imagePath", "order", "createdAt", "updatedAt") VALUES ('cmmciwr8x000qthygj5646k0k', 'cmmcil2670012thpgzehpehrl', '/uploads/1772658171654-IMG-20250830-WA0017.jpg', 0, '2026-03-04 21:02:57.01', '2026-03-04 21:02:57.01');
INSERT INTO public."CampaignImage" (id, "campaignId", "imagePath", "order", "createdAt", "updatedAt") VALUES ('cmmciwr8x000rthygimnec4kp', 'cmmcil2670012thpgzehpehrl', '/uploads/1772658175192-IMG-20250809-WA0106.jpg', 1, '2026-03-04 21:02:57.01', '2026-03-04 21:02:57.01');


--
-- TOC entry 3406 (class 0 OID 350925)
-- Dependencies: 221
-- Data for Name: Donation; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public."Donation" (id, "campaignId", "paymentMethod", "receiptImagePath", amount, "fullName", email, "isZakat", status, "createdAt", "updatedAt", phone, country) VALUES ('cmmcje18a0001thjwvdiyche1', 'cmmcil266000qthpgtb5aywbx', 'crypto', '/uploads/1772658982586-1727608211075.jpg', '500 DT', 'Maissa Ben Fredj', 'maissabfr@gmail.com', false, 'APPROVED', '2026-03-04 21:16:23.018', '2026-03-04 21:20:37.45', '+21658063153', NULL);
INSERT INTO public."Donation" (id, "campaignId", "paymentMethod", "receiptImagePath", amount, "fullName", email, "isZakat", status, "createdAt", "updatedAt", phone, country) VALUES ('cmmcq6y6l0001thzsyxelme3w', 'cmmcil266000qthpgtb5aywbx', 'credit-card', '/uploads/1772670409465-approuve.jpeg', '500 DT', 'hamadi ben fredj', 'hamadi@gmail.com', false, 'PENDING', '2026-03-05 00:26:49.756', '2026-03-05 00:26:49.756', '+21652123698', 'Tunisie');
INSERT INTO public."Donation" (id, "campaignId", "paymentMethod", "receiptImagePath", amount, "fullName", email, "isZakat", status, "createdAt", "updatedAt", phone, country) VALUES ('cmmcq8g8a0001thxcxh2tfzer', 'cmmcil266000qthpgtb5aywbx', 'jawwal', '/uploads/1772670479816-approuve.jpeg', '500 DT', 'Maissa Ben Fredj', 'maissabfr@gmail.com', false, 'PENDING', '2026-03-05 00:27:59.879', '2026-03-05 00:27:59.879', '+21658063153', 'Tunisie');
INSERT INTO public."Donation" (id, "campaignId", "paymentMethod", "receiptImagePath", amount, "fullName", email, "isZakat", status, "createdAt", "updatedAt", phone, country) VALUES ('cmmcqdfa00003thxc2dxv820w', 'cmmcil266000qthpgtb5aywbx', 'vodafone', '/uploads/1772670711938-approuve.jpeg', '500 DT', 'Maissa Ben Fredj', 'maissabfr@gmail.com', false, 'PENDING', '2026-03-05 00:31:51.96', '2026-03-05 00:31:51.96', '+21658063153', 'Tunisie');
INSERT INTO public."Donation" (id, "campaignId", "paymentMethod", "receiptImagePath", amount, "fullName", email, "isZakat", status, "createdAt", "updatedAt", phone, country) VALUES ('cmmdajbgj0005thxcitcqher2', 'cmmcil266000qthpgtb5aywbx', 'arab-bank', '/uploads/1772704579249-approuve.jpeg', '400 Dt', 'Maissa Ben Fredj', 'maissabfr@gmail.com', false, 'PENDING', '2026-03-05 09:56:19.267', '2026-03-05 09:56:19.267', '+21658063153', 'Tunisie');
INSERT INTO public."Donation" (id, "campaignId", "paymentMethod", "receiptImagePath", amount, "fullName", email, "isZakat", status, "createdAt", "updatedAt", phone, country) VALUES ('cmmdakgge0007thxcn6xrj0xv', 'cmmcil266000qthpgtb5aywbx', 'palestine-bank', '/uploads/1772704632385-approuve.jpeg', '100Dt', 'Maissa Ben Fredj', 'maissabfr@gmail.com', false, 'PENDING', '2026-03-05 09:57:12.398', '2026-03-05 09:57:12.398', '58063153', 'Tunisie');
INSERT INTO public."Donation" (id, "campaignId", "paymentMethod", "receiptImagePath", amount, "fullName", email, "isZakat", status, "createdAt", "updatedAt", phone, country) VALUES ('cmmdekcwp0009thxcfomtucrn', NULL, 'vodafone', '/uploads/1772711346211-approuve.jpeg', '700 TND', 'Maissa Ben Fredj', 'maissabfr@gmail.com', true, 'PENDING', '2026-03-05 11:49:06.23', '2026-03-05 11:49:06.23', '+21658063153', 'Tunisia');


--
-- TOC entry 3404 (class 0 OID 350889)
-- Dependencies: 219
-- Data for Name: Gallery; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public."Gallery" (id, "mediaType", url, "titleEn", "titleAr", "descriptionEn", "descriptionAr", "order", "createdAt", "updatedAt") VALUES ('cmmcil206000bthpggf8ymdf0', 'VIDEO', 'https://youtu.be/m8gis8gcTIY', NULL, NULL, NULL, NULL, 1, '2026-03-04 20:53:51.078', '2026-03-04 20:53:51.078');
INSERT INTO public."Gallery" (id, "mediaType", url, "titleEn", "titleAr", "descriptionEn", "descriptionAr", "order", "createdAt", "updatedAt") VALUES ('cmmcil206000cthpgre22ojgh', 'VIDEO', 'https://youtu.be/9BxqpVrFoYk', NULL, NULL, NULL, NULL, 2, '2026-03-04 20:53:51.078', '2026-03-04 20:53:51.078');
INSERT INTO public."Gallery" (id, "mediaType", url, "titleEn", "titleAr", "descriptionEn", "descriptionAr", "order", "createdAt", "updatedAt") VALUES ('cmmcil206000dthpgg0kxfkff', 'VIDEO', 'https://youtu.be/Gaormonh7l0', NULL, NULL, NULL, NULL, 3, '2026-03-04 20:53:51.078', '2026-03-04 20:53:51.078');
INSERT INTO public."Gallery" (id, "mediaType", url, "titleEn", "titleAr", "descriptionEn", "descriptionAr", "order", "createdAt", "updatedAt") VALUES ('cmmcil206000ethpgvq0dp7wi', 'VIDEO', 'https://youtu.be/RG18JGMT_zY', NULL, NULL, NULL, NULL, 4, '2026-03-04 20:53:51.078', '2026-03-04 20:53:51.078');
INSERT INTO public."Gallery" (id, "mediaType", url, "titleEn", "titleAr", "descriptionEn", "descriptionAr", "order", "createdAt", "updatedAt") VALUES ('cmmcil206000fthpgedkx2f1d', 'VIDEO', 'https://youtu.be/mffsIHpQsoY', NULL, NULL, NULL, NULL, 5, '2026-03-04 20:53:51.078', '2026-03-04 20:53:51.078');
INSERT INTO public."Gallery" (id, "mediaType", url, "titleEn", "titleAr", "descriptionEn", "descriptionAr", "order", "createdAt", "updatedAt") VALUES ('cmmcil207000gthpgpgllrqc0', 'VIDEO', 'https://youtu.be/OdF8j2UJgzc', NULL, NULL, NULL, NULL, 6, '2026-03-04 20:53:51.078', '2026-03-04 20:53:51.078');
INSERT INTO public."Gallery" (id, "mediaType", url, "titleEn", "titleAr", "descriptionEn", "descriptionAr", "order", "createdAt", "updatedAt") VALUES ('cmmcil207000hthpge5uxxbal', 'VIDEO', 'https://youtu.be/ZV8AYiXpVDU', NULL, NULL, NULL, NULL, 7, '2026-03-04 20:53:51.078', '2026-03-04 20:53:51.078');
INSERT INTO public."Gallery" (id, "mediaType", url, "titleEn", "titleAr", "descriptionEn", "descriptionAr", "order", "createdAt", "updatedAt") VALUES ('cmmcil207000ithpgdxmi4cpn', 'VIDEO', 'https://youtu.be/a9qngKdXClg', NULL, NULL, NULL, NULL, 8, '2026-03-04 20:53:51.078', '2026-03-04 20:53:51.078');
INSERT INTO public."Gallery" (id, "mediaType", url, "titleEn", "titleAr", "descriptionEn", "descriptionAr", "order", "createdAt", "updatedAt") VALUES ('cmmcil207000jthpg656w71ve', 'VIDEO', 'https://youtu.be/LkQZ9qAuOBM', NULL, NULL, NULL, NULL, 9, '2026-03-04 20:53:51.078', '2026-03-04 20:53:51.078');
INSERT INTO public."Gallery" (id, "mediaType", url, "titleEn", "titleAr", "descriptionEn", "descriptionAr", "order", "createdAt", "updatedAt") VALUES ('cmmcil207000kthpg0oje29rc', 'IMAGE', '/uploads/1772658206593-1727608211949.jpg', 'Aid Distribution', 'توزيع المساعدات', NULL, NULL, 10, '2026-03-04 20:53:51.078', '2026-03-04 21:03:27.938');
INSERT INTO public."Gallery" (id, "mediaType", url, "titleEn", "titleAr", "descriptionEn", "descriptionAr", "order", "createdAt", "updatedAt") VALUES ('cmmcil207000lthpg1x6mr74m', 'IMAGE', '/uploads/1772658214383-IMG-20250830-WA0016.jpg', 'Food Packages', 'طرود غذائية', NULL, NULL, 11, '2026-03-04 20:53:51.078', '2026-03-04 21:03:36.28');
INSERT INTO public."Gallery" (id, "mediaType", url, "titleEn", "titleAr", "descriptionEn", "descriptionAr", "order", "createdAt", "updatedAt") VALUES ('cmmcil207000mthpg582ttin6', 'IMAGE', '/uploads/1772658231971-1727608211387.jpg', 'Water Distribution', 'توزيع المياه', NULL, NULL, 12, '2026-03-04 20:53:51.078', '2026-03-04 21:03:54.029');
INSERT INTO public."Gallery" (id, "mediaType", url, "titleEn", "titleAr", "descriptionEn", "descriptionAr", "order", "createdAt", "updatedAt") VALUES ('cmmcil207000nthpglyfesv4h', 'IMAGE', '/uploads/1772658246223-WhatsApp-Image-2025-07-28-at-10.32.50_3dc07af2.jpg', 'Medical Aid', 'المساعدات الطبية', NULL, NULL, 13, '2026-03-04 20:53:51.078', '2026-03-04 21:04:08.021');
INSERT INTO public."Gallery" (id, "mediaType", url, "titleEn", "titleAr", "descriptionEn", "descriptionAr", "order", "createdAt", "updatedAt") VALUES ('cmmcil207000othpglz2wlgu8', 'IMAGE', '/uploads/1772658255718-WhatsApp-Image-2025-07-28-at-10.32.51_1f7f6604.jpg', 'Children Support', 'دعم الأطفال', NULL, NULL, 14, '2026-03-04 20:53:51.078', '2026-03-04 21:04:17.604');
INSERT INTO public."Gallery" (id, "mediaType", url, "titleEn", "titleAr", "descriptionEn", "descriptionAr", "order", "createdAt", "updatedAt") VALUES ('cmmcil207000pthpg9ncgtu6w', 'IMAGE', '/uploads/1772658269223-WhatsApp-Image-2025-07-28-at-10.32.51_8623d483.jpg', 'Community Help', 'مساعدة المجتمع', NULL, NULL, 15, '2026-03-04 20:53:51.078', '2026-03-04 21:04:30.792');


--
-- TOC entry 3403 (class 0 OID 350869)
-- Dependencies: 218
-- Data for Name: Settings; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public."Settings" (id, "organizationName", email, phone, whatsapp, location, "locationAr", website, facebook, twitter, instagram, linkedin, youtube, tiktok, "createdAt", "updatedAt") VALUES ('cmmcil1xu000athpgmsepb8rt', 'Hand of Goodness', 'handgoodness1@gmail.com', '+972 56-709-0719', '+972 56-709-0719', 'Gaza, Palestine', 'غزة، فلسطين', 'https://handofgoodness.org', 'https://facebook.com/handofgoodness', NULL, 'https://instagram.com/handofgoodness', NULL, NULL, NULL, '2026-03-04 20:53:50.994', '2026-03-04 20:53:50.994');


--
-- TOC entry 3401 (class 0 OID 350851)
-- Dependencies: 216
-- Data for Name: TeamMember; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public."TeamMember" (id, "fullNameEn", "fullNameAr", "descriptionEn", "descriptionAr", "roleEn", "roleAr", "memberType", "typeEn", "typeAr", image, "createdAt", "updatedAt") VALUES ('cmmcil1ux0002thpg1kkri9xx', 'Nasser Al-Ayadi', 'ناصر العايدي', 'Nasser facilitates organizational coordination, partnerships, and public engagement. His expertise includes emergency response, data coordination, and media-related activities. He enhances communication and collaboration, emphasizing professionalism, transparency, and accountability.', 'يقود ناصر جهود التنسيق التنظيمي وبناء الشراكات الاستراتيجية، مشكّلًا حلقة الوصل بين المؤسسة والجمهور والجهات الداعمة. تتركز خبراته في إدارة الاستجابة للطوارئ، وتنسيق البيانات، والإعلام الإنساني. يعمل ناصر على تعزيز قنوات التواصل والتعاون بروح مهنية عالية، مؤمنًا بأن الشفافية والمساءلة هما الركيزتان الأساسيتان لبناء الثقة واستدامة العطاء.', 'Deputy Director & Public Relations', 'نائب المدير ومسؤول العلاقات العامة', 'CORE_TEAM', 'Core Team', 'الفريق الأساسي: قيادة بروح المسؤولية', '/images/team/placeholder.jpg', '2026-03-04 20:53:50.889', '2026-03-04 20:53:50.889');
INSERT INTO public."TeamMember" (id, "fullNameEn", "fullNameAr", "descriptionEn", "descriptionAr", "roleEn", "roleAr", "memberType", "typeEn", "typeAr", image, "createdAt", "updatedAt") VALUES ('cmmcil1ux0003thpgap59mrin', 'Omayya Abu Zaiter', 'أمية أبو زعيتر', 'Omayya has over twenty years of experience in early childhood education and community support. She collaborates closely with children and families through educational activities, psychosocial support, and community outreach. Her work demonstrates a deep commitment to learning, care, and the well-being of the community.', 'تُسخّر أمية خبرة تزيد عن عشرين عامًا في مجال التعليم في مرحلة الطفولة المبكرة والدعم المجتمعي لخدمة أهداف المؤسسة. تعمل أمية عن قرب مع الأطفال والعائلات، حيث تقود الأنشطة التعليمية وجلسات الدعم النفسي والاجتماعي، وتدير قنوات التواصل المجتمعي بمهارة عالية. يعكس عملها التزامًا عميقًا بقيم التعلم، وبناء بيئة آمنة تضمن رفاه المجتمع واستقرار أفراده.', 'Education & Community Support', 'مسؤولة التعليم والدعم المجتمعي', 'CORE_TEAM', 'Core Team', 'الفريق الأساسي: قيادة بروح المسؤولية', '/images/team/placeholder.jpg', '2026-03-04 20:53:50.889', '2026-03-04 20:53:50.889');
INSERT INTO public."TeamMember" (id, "fullNameEn", "fullNameAr", "descriptionEn", "descriptionAr", "roleEn", "roleAr", "memberType", "typeEn", "typeAr", image, "createdAt", "updatedAt") VALUES ('cmmcil1ux0005thpgzm6pvn3d', 'Anas Abu Al-Ouf', 'أنس أبو العوف', 'Anas is involved in implementing projects, coordinating activities, and raising awareness. His experience includes media, project execution, and community programs. He plays a key role in organizing relief efforts, emphasizing teamwork, credibility, and service.', 'يؤدي أنس دورًا محوريًا في تحويل خطط المشاريع إلى واقع ملموس، من خلال تنسيق الأنشطة الميدانية ورفع مستوى الوعي المجتمعي ببرامج المؤسسة. تستند خبرته إلى مزيج من العمل الإعلامي وإدارة البرامج المجتمعية؛ حيث يشرف على تنظيم جهود الإغاثة بروح الفريق، مع التزام صارم بـالمصداقية العالية وتفانٍ مستمر في خدمة الناس.', 'Projects Coordination & Media Support', 'تنسيق المشاريع والدعم الإعلامي', 'CORE_TEAM', 'Core Team', 'الفريق الأساسي: قيادة بروح المسؤولية', '/images/team/placeholder.jpg', '2026-03-04 20:53:50.889', '2026-03-04 20:53:50.889');
INSERT INTO public."TeamMember" (id, "fullNameEn", "fullNameAr", "descriptionEn", "descriptionAr", "roleEn", "roleAr", "memberType", "typeEn", "typeAr", image, "createdAt", "updatedAt") VALUES ('cmmcil1ux0006thpg4nol3gmj', 'Ammar Masmah', 'عمار مسمح', 'Ammar specializes in photography and visual documentation for programs and activities. He honed his skills through training and practical experience during the war, contributing to responsible storytelling that honors privacy and dignity.', 'يتخصص عمار في صياغة الرواية البصرية للمؤسسة من خلال التصوير والتوثيق الفوتوغرافي والسينمائي. صقل عمار مهاراته من خلال التجربة العملية القاسية خلال الحرب، وهو ما جعله يتبنى منهجًا في التوثيق يجمع بين الاحترافية الفنية وبين السرد المسؤول الذي يراعي خصوصية العائلات ويضع كرامتها فوق كل اعتبار.', 'Media & Documentation', 'مسؤول الإعلام والتوثيق', 'CORE_TEAM', 'Core Team', 'الفريق الأساسي: قيادة بروح المسؤولية', '/images/team/placeholder.jpg', '2026-03-04 20:53:50.889', '2026-03-04 20:53:50.889');
INSERT INTO public."TeamMember" (id, "fullNameEn", "fullNameAr", "descriptionEn", "descriptionAr", "roleEn", "roleAr", "memberType", "typeEn", "typeAr", image, "createdAt", "updatedAt") VALUES ('cmmcil1ux0004thpgw3g31pl9', 'Fadi Al-Saadi', 'فادي السعدي', 'Fadi supports programs focused on children, including recreational activities, art, and community events. With a background in design and creative engagement, he helps create supportive and engaging environments for children.', 'يتولى فادي مهام تصميم وإدارة البرامج المخصصة للأطفال، بما تشمله من أنشطة ترفيهية وفنية وفعاليات مجتمعية مبتكرة. بفضل خلفيته في التصميم والتفاعل الإبداعي، يساهم فادي في خلق بيئات داعمة وجاذبة، تمنح الأطفال مساحة للتعبير عن أنفسهم وتساعدهم على تجاوز التحديات من خلال أدوات الفن واللعب.', 'Children''s Activities & Community Engagement', 'مسؤول أنشطة الأطفال والتفاعل المجتمعي', 'CORE_TEAM', 'Core Team', 'الفريق الأساسي: قيادة بروح المسؤولية', '/uploads/1772664938472-femmegaza.jpeg', '2026-03-04 20:53:50.889', '2026-03-04 22:55:39.537');
INSERT INTO public."TeamMember" (id, "fullNameEn", "fullNameAr", "descriptionEn", "descriptionAr", "roleEn", "roleAr", "memberType", "typeEn", "typeAr", image, "createdAt", "updatedAt") VALUES ('cmmcil1ux0007thpgl3ci4ejt', 'Mohammad Ghaith Saqallah', 'محمد غيث سقا الله', 'Mohammad assists with technical and digital tasks for the organization. With a background in web studies and practical experience, he provides operational support as required.', 'يتولى محمد إدارة الجوانب التقنية والرقمية التي تضمن استمرارية العمليات التشغيلية للمنظمة. بفضل خلفيته الأكاديمية في دراسات الويب وخبرته التقنية، يقدم محمداً دعمًا تقنيًا متكاملاً يسهم في تعزيز البنية الرقمية لـ هاند چودنس (يد الخير)، مما يسهل وصول رسالتنا إلى العالم بكفاءة ووضوح.', 'Technical Support', 'مسؤول الدعم التقني', 'CORE_TEAM', 'Core Team', 'الفريق الأساسي: قيادة بروح المسؤولية', '/images/team/placeholder.jpg', '2026-03-04 20:53:50.889', '2026-03-04 20:53:50.889');
INSERT INTO public."TeamMember" (id, "fullNameEn", "fullNameAr", "descriptionEn", "descriptionAr", "roleEn", "roleAr", "memberType", "typeEn", "typeAr", image, "createdAt", "updatedAt") VALUES ('cmmcil1ux0008thpgioc5bjoi', 'Ibrahim Abu Huweidi', 'إبراهيم أبو هويدي', 'Ibrahim is a university architecture student with a strong interest in community service and creative expression. He contributes through teamwork and engagement, supporting initiatives that serve people with dignity.', 'إبراهيم طالب في كلية الهندسة المعمارية، يجمع بين الرؤية الهندسية والشغف العميق بخدمة المجتمع والتعبير الإبداعي. يساهم إبراهيم بفاعلية في العمل الميداني، ويشارك في المبادرات التي تهدف إلى صون كرامة الناس وتقديم الدعم لهم.', 'Volunteer', 'متطوع', 'VOLUNTEER', 'Volunteers', 'سفراء العطاء - المتطوعون', '/images/team/placeholder.jpg', '2026-03-04 20:53:50.889', '2026-03-04 20:53:50.889');
INSERT INTO public."TeamMember" (id, "fullNameEn", "fullNameAr", "descriptionEn", "descriptionAr", "roleEn", "roleAr", "memberType", "typeEn", "typeAr", image, "createdAt", "updatedAt") VALUES ('cmmcil1ux0009thpgnawbrgx9', 'Mohammad Omari', 'محمد عمري', 'Mohammad is a university student majoring in Computer Information Systems and has experience in charitable work and community activities. He actively supports humanitarian efforts through effective coordination, clear communication, and teamwork.', 'محمد طالب في تخصص نظم معلومات الحاسوب، ولديه خبرة تراكمية في العمل الخيري والأنشطة المجتمعية. يدعم محمد الجهود الإنسانية من خلال مهاراته في التنسيق الفعّال، والتواصل الواضح، وروح الفريق التي تضفي حيويةً وتنظيمًا على مهامنا الميدانية.', 'Volunteer', 'متطوع', 'VOLUNTEER', 'Volunteers', 'سفراء العطاء - المتطوعون', '/images/team/placeholder.jpg', '2026-03-04 20:53:50.889', '2026-03-04 20:53:50.889');
INSERT INTO public."TeamMember" (id, "fullNameEn", "fullNameAr", "descriptionEn", "descriptionAr", "roleEn", "roleAr", "memberType", "typeEn", "typeAr", image, "createdAt", "updatedAt") VALUES ('cmmcil1ux0001thpgrt69u62h', 'Dina Nader Abu Amra', 'دينا نادر أبو عمرة', 'Dina founded Hand of Goodness in July 2024 during the war in Gaza, transforming a grassroots volunteer effort into a registered humanitarian organization. She has a background in emergency nursing and humanitarian training, with experience in direct response and community coordination. Dina oversees leadership, program direction, and ethical standards with a focus on dignity, transparency, and community-led action.', 'وضعت دينا حجر الأساس لـ هاند چودنس (يد الخير) في يوليو 2024، في ذروة الحرب على غزة، حيث استطاعت بحنكتها تحويل مبادرة تطوعية شعبية إلى منظمة إنسانية مسجلة ومنظمة. تستند دينا إلى خلفية علمية متينة في تمريض الإسعاف والطوارئ والتدريب الإنساني، وتمتلك خبرة ميدانية واسعة في الاستجابة المباشرة للأزمات وتنسيق الجهود المجتمعية. تتولى دينا مهام القيادة والتوجيه وإرساء المعايير الأخلاقية، مع تركيز راسخ على الكرامة، والشفافية، والعمل الذي ينبع من المجتمع وإليه.', 'Founder & Director', 'المؤسِّسة والمديرة التنفيذية', 'CORE_TEAM', 'Core Team', 'الفريق الأساسي: قيادة بروح المسؤولية', '/uploads/1772664580213-femmegaza.jpeg', '2026-03-04 20:53:50.889', '2026-03-04 22:49:42.52');


--
-- TOC entry 3400 (class 0 OID 350843)
-- Dependencies: 215
-- Data for Name: User; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public."User" (id, email, name, password, "createdAt", "updatedAt") VALUES ('cmmcil1o60000thpgi6avp8lk', 'admin@handofgoodness.org', 'Admin', '$2b$10$Yzo5HQg4hXHF6mJEy.RGvO97Ts7mzEK/3niO244ag6XGzddJ4gTg2', '2026-03-04 20:53:50.617', '2026-03-04 20:53:50.617');


--
-- TOC entry 3399 (class 0 OID 350829)
-- Dependencies: 214
-- Data for Name: _prisma_migrations; Type: TABLE DATA; Schema: public; Owner: postgres
--

INSERT INTO public._prisma_migrations (id, checksum, finished_at, migration_name, logs, rolled_back_at, started_at, applied_steps_count) VALUES ('dba93cdd-0631-473a-b603-9a67c6756ad3', '65a5184841970c23200e8063fc6edf8831ded908cc1102916c40927823599b52', '2026-03-04 21:53:37.823108+01', '20260226094657_init', NULL, NULL, '2026-03-04 21:53:37.794553+01', 1);
INSERT INTO public._prisma_migrations (id, checksum, finished_at, migration_name, logs, rolled_back_at, started_at, applied_steps_count) VALUES ('bedda1f7-16d3-47ed-8a1c-8024341a1167', 'd71130d670fc1629bae759d0ce5b75f9559d435c4c003e89dba3943524a12a56', '2026-03-04 21:53:37.835904+01', '20260227120822_add_settings_model', NULL, NULL, '2026-03-04 21:53:37.823979+01', 1);
INSERT INTO public._prisma_migrations (id, checksum, finished_at, migration_name, logs, rolled_back_at, started_at, applied_steps_count) VALUES ('0864a031-d9ab-4aa1-9568-cf02b4a757b1', '0022303bc6588d98141f5914516f4e49b1de8b5d28c536005032f628147fafe1', '2026-03-04 21:53:37.893281+01', '20260227124825_add_gallery_model', NULL, NULL, '2026-03-04 21:53:37.836828+01', 1);
INSERT INTO public._prisma_migrations (id, checksum, finished_at, migration_name, logs, rolled_back_at, started_at, applied_steps_count) VALUES ('148f98ed-bf85-4e88-9d18-651e5b27255e', 'f5e4d4675b69bba62eec103fbcc3f6fd34ff1a63894e8bad8e5fd5890777dfef', '2026-03-04 21:53:37.947087+01', '20260302215724_add_campaign_model', NULL, NULL, '2026-03-04 21:53:37.894677+01', 1);
INSERT INTO public._prisma_migrations (id, checksum, finished_at, migration_name, logs, rolled_back_at, started_at, applied_steps_count) VALUES ('9c8af8dd-1e65-4a49-be2c-21c0f9afab06', '34c4447c7c013f2d59fc91df42f426234cf76318f2348709396d4b9b4a9477db', '2026-03-04 21:53:38.019497+01', '20260302215725_add_campaign_gallery_images', NULL, NULL, '2026-03-04 21:53:37.948352+01', 1);
INSERT INTO public._prisma_migrations (id, checksum, finished_at, migration_name, logs, rolled_back_at, started_at, applied_steps_count) VALUES ('082fdd83-ba17-4e83-9e43-b9d11befa5fd', 'fdbf5b7ac279adab17e761dafb57cfd136004fa3d3f7f84878af0c9635416224', '2026-03-04 21:53:38.122436+01', '20260302215726_add_donation_model', NULL, NULL, '2026-03-04 21:53:38.020669+01', 1);
INSERT INTO public._prisma_migrations (id, checksum, finished_at, migration_name, logs, rolled_back_at, started_at, applied_steps_count) VALUES ('f91e84c8-6372-4f68-81bb-969075d3d7ba', 'fcfc02378fed4b4007ca9a60aef3b0b14db9680844a5c2b4951cb697ebab599d', '2026-03-04 22:13:33.762319+01', '20260304100000_add_donation_phone', NULL, NULL, '2026-03-04 22:13:33.758393+01', 1);
INSERT INTO public._prisma_migrations (id, checksum, finished_at, migration_name, logs, rolled_back_at, started_at, applied_steps_count) VALUES ('4c510641-8da5-41eb-b9c3-702bef446657', '8886b51c25f06c2b3e4b08adecb6836be7162ba36093913f0c2c0497f5d00ee3', '2026-03-05 01:02:32.271936+01', '20260305100000_add_donation_country', NULL, NULL, '2026-03-05 01:02:32.264693+01', 1);


--
-- TOC entry 3248 (class 2606 OID 350910)
-- Name: CampaignImage CampaignImage_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."CampaignImage"
    ADD CONSTRAINT "CampaignImage_pkey" PRIMARY KEY (id);


--
-- TOC entry 3241 (class 2606 OID 350867)
-- Name: Campaign Campaign_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."Campaign"
    ADD CONSTRAINT "Campaign_pkey" PRIMARY KEY (id);


--
-- TOC entry 3253 (class 2606 OID 350934)
-- Name: Donation Donation_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."Donation"
    ADD CONSTRAINT "Donation_pkey" PRIMARY KEY (id);


--
-- TOC entry 3245 (class 2606 OID 350898)
-- Name: Gallery Gallery_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."Gallery"
    ADD CONSTRAINT "Gallery_pkey" PRIMARY KEY (id);


--
-- TOC entry 3243 (class 2606 OID 350882)
-- Name: Settings Settings_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."Settings"
    ADD CONSTRAINT "Settings_pkey" PRIMARY KEY (id);


--
-- TOC entry 3239 (class 2606 OID 350859)
-- Name: TeamMember TeamMember_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."TeamMember"
    ADD CONSTRAINT "TeamMember_pkey" PRIMARY KEY (id);


--
-- TOC entry 3237 (class 2606 OID 350850)
-- Name: User User_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."User"
    ADD CONSTRAINT "User_pkey" PRIMARY KEY (id);


--
-- TOC entry 3234 (class 2606 OID 350837)
-- Name: _prisma_migrations _prisma_migrations_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public._prisma_migrations
    ADD CONSTRAINT _prisma_migrations_pkey PRIMARY KEY (id);


--
-- TOC entry 3246 (class 1259 OID 350911)
-- Name: CampaignImage_campaignId_idx; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX "CampaignImage_campaignId_idx" ON public."CampaignImage" USING btree ("campaignId");


--
-- TOC entry 3249 (class 1259 OID 350935)
-- Name: Donation_campaignId_idx; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX "Donation_campaignId_idx" ON public."Donation" USING btree ("campaignId");


--
-- TOC entry 3250 (class 1259 OID 350938)
-- Name: Donation_createdAt_idx; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX "Donation_createdAt_idx" ON public."Donation" USING btree ("createdAt");


--
-- TOC entry 3251 (class 1259 OID 350937)
-- Name: Donation_isZakat_idx; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX "Donation_isZakat_idx" ON public."Donation" USING btree ("isZakat");


--
-- TOC entry 3254 (class 1259 OID 350936)
-- Name: Donation_status_idx; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX "Donation_status_idx" ON public."Donation" USING btree (status);


--
-- TOC entry 3235 (class 1259 OID 350868)
-- Name: User_email_key; Type: INDEX; Schema: public; Owner: postgres
--

CREATE UNIQUE INDEX "User_email_key" ON public."User" USING btree (email);


--
-- TOC entry 3255 (class 2606 OID 350912)
-- Name: CampaignImage CampaignImage_campaignId_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."CampaignImage"
    ADD CONSTRAINT "CampaignImage_campaignId_fkey" FOREIGN KEY ("campaignId") REFERENCES public."Campaign"(id) ON UPDATE CASCADE ON DELETE CASCADE;


--
-- TOC entry 3256 (class 2606 OID 350939)
-- Name: Donation Donation_campaignId_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public."Donation"
    ADD CONSTRAINT "Donation_campaignId_fkey" FOREIGN KEY ("campaignId") REFERENCES public."Campaign"(id) ON UPDATE CASCADE ON DELETE SET NULL;


--
-- TOC entry 3414 (class 0 OID 0)
-- Dependencies: 5
-- Name: SCHEMA public; Type: ACL; Schema: -; Owner: postgres
--

REVOKE USAGE ON SCHEMA public FROM PUBLIC;


-- Completed on 2026-05-07 11:44:13

--
-- PostgreSQL database dump complete
--

