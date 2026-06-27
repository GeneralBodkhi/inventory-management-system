--
-- PostgreSQL database dump
--

\restrict ZIFDD1Ad859beD1rskd77fOw6lI6O11EAvz0DBUKmse563cmCuhrYGhqZhV0aah

-- Dumped from database version 18.4
-- Dumped by pg_dump version 18.4

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

--
-- Name: public; Type: SCHEMA; Schema: -; Owner: inventory_user
--

-- *not* creating schema, since initdb creates it


ALTER SCHEMA public OWNER TO inventory_user;

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: branches; Type: TABLE; Schema: public; Owner: inventory_user
--

CREATE TABLE public.branches (
    id bigint NOT NULL,
    address character varying(255) NOT NULL,
    city character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.branches OWNER TO inventory_user;

--
-- Name: branches_id_seq; Type: SEQUENCE; Schema: public; Owner: inventory_user
--

CREATE SEQUENCE public.branches_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.branches_id_seq OWNER TO inventory_user;

--
-- Name: branches_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: inventory_user
--

ALTER SEQUENCE public.branches_id_seq OWNED BY public.branches.id;


--
-- Name: cache; Type: TABLE; Schema: public; Owner: inventory_user
--

CREATE TABLE public.cache (
    key character varying(255) NOT NULL,
    value text NOT NULL,
    expiration bigint NOT NULL
);


ALTER TABLE public.cache OWNER TO inventory_user;

--
-- Name: cache_locks; Type: TABLE; Schema: public; Owner: inventory_user
--

CREATE TABLE public.cache_locks (
    key character varying(255) NOT NULL,
    owner character varying(255) NOT NULL,
    expiration bigint NOT NULL
);


ALTER TABLE public.cache_locks OWNER TO inventory_user;

--
-- Name: dashboard_branches; Type: TABLE; Schema: public; Owner: inventory_user
--

CREATE TABLE public.dashboard_branches (
    id integer NOT NULL,
    address character varying(255) NOT NULL,
    city character varying(255) NOT NULL,
    created_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.dashboard_branches OWNER TO inventory_user;

--
-- Name: dashboard_branches_id_seq; Type: SEQUENCE; Schema: public; Owner: inventory_user
--

CREATE SEQUENCE public.dashboard_branches_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.dashboard_branches_id_seq OWNER TO inventory_user;

--
-- Name: dashboard_branches_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: inventory_user
--

ALTER SEQUENCE public.dashboard_branches_id_seq OWNED BY public.dashboard_branches.id;


--
-- Name: failed_jobs; Type: TABLE; Schema: public; Owner: inventory_user
--

CREATE TABLE public.failed_jobs (
    id bigint NOT NULL,
    uuid character varying(255) NOT NULL,
    connection character varying(255) NOT NULL,
    queue character varying(255) NOT NULL,
    payload text NOT NULL,
    exception text NOT NULL,
    failed_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


ALTER TABLE public.failed_jobs OWNER TO inventory_user;

--
-- Name: failed_jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: inventory_user
--

CREATE SEQUENCE public.failed_jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.failed_jobs_id_seq OWNER TO inventory_user;

--
-- Name: failed_jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: inventory_user
--

ALTER SEQUENCE public.failed_jobs_id_seq OWNED BY public.failed_jobs.id;


--
-- Name: job_batches; Type: TABLE; Schema: public; Owner: inventory_user
--

CREATE TABLE public.job_batches (
    id character varying(255) NOT NULL,
    name character varying(255) NOT NULL,
    total_jobs integer NOT NULL,
    pending_jobs integer NOT NULL,
    failed_jobs integer NOT NULL,
    failed_job_ids text NOT NULL,
    options text,
    cancelled_at integer,
    created_at integer NOT NULL,
    finished_at integer
);


ALTER TABLE public.job_batches OWNER TO inventory_user;

--
-- Name: jobs; Type: TABLE; Schema: public; Owner: inventory_user
--

CREATE TABLE public.jobs (
    id bigint NOT NULL,
    queue character varying(255) NOT NULL,
    payload text NOT NULL,
    attempts smallint NOT NULL,
    reserved_at integer,
    available_at integer NOT NULL,
    created_at integer NOT NULL
);


ALTER TABLE public.jobs OWNER TO inventory_user;

--
-- Name: jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: inventory_user
--

CREATE SEQUENCE public.jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.jobs_id_seq OWNER TO inventory_user;

--
-- Name: jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: inventory_user
--

ALTER SEQUENCE public.jobs_id_seq OWNED BY public.jobs.id;


--
-- Name: kit_item_pivot; Type: TABLE; Schema: public; Owner: inventory_user
--

CREATE TABLE public.kit_item_pivot (
    id bigint NOT NULL,
    kit_id bigint NOT NULL,
    kit_item_id bigint NOT NULL,
    count integer DEFAULT 1 NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.kit_item_pivot OWNER TO inventory_user;

--
-- Name: kit_item_pivot_id_seq; Type: SEQUENCE; Schema: public; Owner: inventory_user
--

CREATE SEQUENCE public.kit_item_pivot_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.kit_item_pivot_id_seq OWNER TO inventory_user;

--
-- Name: kit_item_pivot_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: inventory_user
--

ALTER SEQUENCE public.kit_item_pivot_id_seq OWNED BY public.kit_item_pivot.id;


--
-- Name: kit_items; Type: TABLE; Schema: public; Owner: inventory_user
--

CREATE TABLE public.kit_items (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    comment text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.kit_items OWNER TO inventory_user;

--
-- Name: kit_items_id_seq; Type: SEQUENCE; Schema: public; Owner: inventory_user
--

CREATE SEQUENCE public.kit_items_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.kit_items_id_seq OWNER TO inventory_user;

--
-- Name: kit_items_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: inventory_user
--

ALTER SEQUENCE public.kit_items_id_seq OWNED BY public.kit_items.id;


--
-- Name: kits; Type: TABLE; Schema: public; Owner: inventory_user
--

CREATE TABLE public.kits (
    id bigint NOT NULL,
    number character varying(255) NOT NULL,
    branch_id bigint NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.kits OWNER TO inventory_user;

--
-- Name: kits_id_seq; Type: SEQUENCE; Schema: public; Owner: inventory_user
--

CREATE SEQUENCE public.kits_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.kits_id_seq OWNER TO inventory_user;

--
-- Name: kits_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: inventory_user
--

ALTER SEQUENCE public.kits_id_seq OWNED BY public.kits.id;


--
-- Name: migration; Type: TABLE; Schema: public; Owner: inventory_user
--

CREATE TABLE public.migration (
    version character varying(180) NOT NULL,
    apply_time integer
);


ALTER TABLE public.migration OWNER TO inventory_user;

--
-- Name: migrations; Type: TABLE; Schema: public; Owner: inventory_user
--

CREATE TABLE public.migrations (
    id integer NOT NULL,
    migration character varying(255) NOT NULL,
    batch integer NOT NULL
);


ALTER TABLE public.migrations OWNER TO inventory_user;

--
-- Name: migrations_id_seq; Type: SEQUENCE; Schema: public; Owner: inventory_user
--

CREATE SEQUENCE public.migrations_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.migrations_id_seq OWNER TO inventory_user;

--
-- Name: migrations_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: inventory_user
--

ALTER SEQUENCE public.migrations_id_seq OWNED BY public.migrations.id;


--
-- Name: part_types; Type: TABLE; Schema: public; Owner: inventory_user
--

CREATE TABLE public.part_types (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    comment text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.part_types OWNER TO inventory_user;

--
-- Name: part_types_id_seq; Type: SEQUENCE; Schema: public; Owner: inventory_user
--

CREATE SEQUENCE public.part_types_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.part_types_id_seq OWNER TO inventory_user;

--
-- Name: part_types_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: inventory_user
--

ALTER SEQUENCE public.part_types_id_seq OWNED BY public.part_types.id;


--
-- Name: personal_access_tokens; Type: TABLE; Schema: public; Owner: inventory_user
--

CREATE TABLE public.personal_access_tokens (
    id bigint NOT NULL,
    tokenable_type character varying(255) NOT NULL,
    tokenable_id bigint NOT NULL,
    name text NOT NULL,
    token character varying(64) NOT NULL,
    abilities text,
    last_used_at timestamp(0) without time zone,
    expires_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.personal_access_tokens OWNER TO inventory_user;

--
-- Name: personal_access_tokens_id_seq; Type: SEQUENCE; Schema: public; Owner: inventory_user
--

CREATE SEQUENCE public.personal_access_tokens_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.personal_access_tokens_id_seq OWNER TO inventory_user;

--
-- Name: personal_access_tokens_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: inventory_user
--

ALTER SEQUENCE public.personal_access_tokens_id_seq OWNED BY public.personal_access_tokens.id;


--
-- Name: project_parts; Type: TABLE; Schema: public; Owner: inventory_user
--

CREATE TABLE public.project_parts (
    id bigint NOT NULL,
    part_type_id bigint NOT NULL,
    project_id bigint NOT NULL,
    count integer DEFAULT 1 NOT NULL,
    is_available boolean DEFAULT false NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.project_parts OWNER TO inventory_user;

--
-- Name: project_parts_id_seq; Type: SEQUENCE; Schema: public; Owner: inventory_user
--

CREATE SEQUENCE public.project_parts_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.project_parts_id_seq OWNER TO inventory_user;

--
-- Name: project_parts_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: inventory_user
--

ALTER SEQUENCE public.project_parts_id_seq OWNED BY public.project_parts.id;


--
-- Name: projects; Type: TABLE; Schema: public; Owner: inventory_user
--

CREATE TABLE public.projects (
    id bigint NOT NULL,
    branch_id bigint NOT NULL,
    name character varying(255) NOT NULL,
    difficulty_level character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.projects OWNER TO inventory_user;

--
-- Name: projects_id_seq; Type: SEQUENCE; Schema: public; Owner: inventory_user
--

CREATE SEQUENCE public.projects_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.projects_id_seq OWNER TO inventory_user;

--
-- Name: projects_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: inventory_user
--

ALTER SEQUENCE public.projects_id_seq OWNED BY public.projects.id;


--
-- Name: users; Type: TABLE; Schema: public; Owner: inventory_user
--

CREATE TABLE public.users (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    username character varying(255) NOT NULL,
    password character varying(255) NOT NULL,
    role character varying(255) DEFAULT 'admin'::character varying NOT NULL,
    branch_id bigint,
    remember_token character varying(100),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT users_role_check CHECK (((role)::text = ANY ((ARRAY['superadmin'::character varying, 'admin'::character varying])::text[])))
);


ALTER TABLE public.users OWNER TO inventory_user;

--
-- Name: users_id_seq; Type: SEQUENCE; Schema: public; Owner: inventory_user
--

CREATE SEQUENCE public.users_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.users_id_seq OWNER TO inventory_user;

--
-- Name: users_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: inventory_user
--

ALTER SEQUENCE public.users_id_seq OWNED BY public.users.id;


--
-- Name: warehouse_kits; Type: TABLE; Schema: public; Owner: inventory_user
--

CREATE TABLE public.warehouse_kits (
    id bigint NOT NULL,
    branch_id bigint NOT NULL,
    kit_id bigint NOT NULL,
    count integer DEFAULT 0 NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.warehouse_kits OWNER TO inventory_user;

--
-- Name: warehouse_kits_id_seq; Type: SEQUENCE; Schema: public; Owner: inventory_user
--

CREATE SEQUENCE public.warehouse_kits_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.warehouse_kits_id_seq OWNER TO inventory_user;

--
-- Name: warehouse_kits_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: inventory_user
--

ALTER SEQUENCE public.warehouse_kits_id_seq OWNED BY public.warehouse_kits.id;


--
-- Name: warehouse_parts; Type: TABLE; Schema: public; Owner: inventory_user
--

CREATE TABLE public.warehouse_parts (
    id bigint NOT NULL,
    branch_id bigint NOT NULL,
    part_type_id bigint NOT NULL,
    count integer DEFAULT 0 NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.warehouse_parts OWNER TO inventory_user;

--
-- Name: warehouse_parts_id_seq; Type: SEQUENCE; Schema: public; Owner: inventory_user
--

CREATE SEQUENCE public.warehouse_parts_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.warehouse_parts_id_seq OWNER TO inventory_user;

--
-- Name: warehouse_parts_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: inventory_user
--

ALTER SEQUENCE public.warehouse_parts_id_seq OWNED BY public.warehouse_parts.id;


--
-- Name: branches id; Type: DEFAULT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.branches ALTER COLUMN id SET DEFAULT nextval('public.branches_id_seq'::regclass);


--
-- Name: dashboard_branches id; Type: DEFAULT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.dashboard_branches ALTER COLUMN id SET DEFAULT nextval('public.dashboard_branches_id_seq'::regclass);


--
-- Name: failed_jobs id; Type: DEFAULT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.failed_jobs ALTER COLUMN id SET DEFAULT nextval('public.failed_jobs_id_seq'::regclass);


--
-- Name: jobs id; Type: DEFAULT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.jobs ALTER COLUMN id SET DEFAULT nextval('public.jobs_id_seq'::regclass);


--
-- Name: kit_item_pivot id; Type: DEFAULT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.kit_item_pivot ALTER COLUMN id SET DEFAULT nextval('public.kit_item_pivot_id_seq'::regclass);


--
-- Name: kit_items id; Type: DEFAULT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.kit_items ALTER COLUMN id SET DEFAULT nextval('public.kit_items_id_seq'::regclass);


--
-- Name: kits id; Type: DEFAULT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.kits ALTER COLUMN id SET DEFAULT nextval('public.kits_id_seq'::regclass);


--
-- Name: migrations id; Type: DEFAULT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.migrations ALTER COLUMN id SET DEFAULT nextval('public.migrations_id_seq'::regclass);


--
-- Name: part_types id; Type: DEFAULT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.part_types ALTER COLUMN id SET DEFAULT nextval('public.part_types_id_seq'::regclass);


--
-- Name: personal_access_tokens id; Type: DEFAULT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.personal_access_tokens ALTER COLUMN id SET DEFAULT nextval('public.personal_access_tokens_id_seq'::regclass);


--
-- Name: project_parts id; Type: DEFAULT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.project_parts ALTER COLUMN id SET DEFAULT nextval('public.project_parts_id_seq'::regclass);


--
-- Name: projects id; Type: DEFAULT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.projects ALTER COLUMN id SET DEFAULT nextval('public.projects_id_seq'::regclass);


--
-- Name: users id; Type: DEFAULT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.users ALTER COLUMN id SET DEFAULT nextval('public.users_id_seq'::regclass);


--
-- Name: warehouse_kits id; Type: DEFAULT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.warehouse_kits ALTER COLUMN id SET DEFAULT nextval('public.warehouse_kits_id_seq'::regclass);


--
-- Name: warehouse_parts id; Type: DEFAULT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.warehouse_parts ALTER COLUMN id SET DEFAULT nextval('public.warehouse_parts_id_seq'::regclass);


--
-- Data for Name: branches; Type: TABLE DATA; Schema: public; Owner: inventory_user
--

COPY public.branches (id, address, city, created_at, updated_at) FROM stdin;
1	ул. Ленина, д. 10	Санкт-Петербург	2026-06-10 09:04:06	2026-06-10 09:04:06
2	ул. Тверская, д. 5	Москва	2026-06-10 09:04:06	2026-06-10 09:04:06
3	ул. Кирова, д. 12	Новосибирск	2026-06-10 09:04:06	2026-06-10 09:04:06
\.


--
-- Data for Name: cache; Type: TABLE DATA; Schema: public; Owner: inventory_user
--

COPY public.cache (key, value, expiration) FROM stdin;
\.


--
-- Data for Name: cache_locks; Type: TABLE DATA; Schema: public; Owner: inventory_user
--

COPY public.cache_locks (key, owner, expiration) FROM stdin;
\.


--
-- Data for Name: dashboard_branches; Type: TABLE DATA; Schema: public; Owner: inventory_user
--

COPY public.dashboard_branches (id, address, city, created_at) FROM stdin;
\.


--
-- Data for Name: failed_jobs; Type: TABLE DATA; Schema: public; Owner: inventory_user
--

COPY public.failed_jobs (id, uuid, connection, queue, payload, exception, failed_at) FROM stdin;
\.


--
-- Data for Name: job_batches; Type: TABLE DATA; Schema: public; Owner: inventory_user
--

COPY public.job_batches (id, name, total_jobs, pending_jobs, failed_jobs, failed_job_ids, options, cancelled_at, created_at, finished_at) FROM stdin;
\.


--
-- Data for Name: jobs; Type: TABLE DATA; Schema: public; Owner: inventory_user
--

COPY public.jobs (id, queue, payload, attempts, reserved_at, available_at, created_at) FROM stdin;
\.


--
-- Data for Name: kit_item_pivot; Type: TABLE DATA; Schema: public; Owner: inventory_user
--

COPY public.kit_item_pivot (id, kit_id, kit_item_id, count, created_at, updated_at) FROM stdin;
3	2	2	4	2026-06-10 09:04:07	2026-06-10 09:04:07
4	2	4	10	2026-06-10 09:04:07	2026-06-10 09:04:07
5	1	4	1	2026-06-10 10:30:04	2026-06-10 11:06:00
1	1	1	2	2026-06-10 09:04:07	2026-06-10 11:06:00
\.


--
-- Data for Name: kit_items; Type: TABLE DATA; Schema: public; Owner: inventory_user
--

COPY public.kit_items (id, name, comment, created_at, updated_at) FROM stdin;
2	Сервопривод SG90 (Компонент набора)	\N	2026-06-10 09:04:07	2026-06-10 09:04:07
3	Дисплей OLED 0.96 (Компонент набора)	\N	2026-06-10 09:04:07	2026-06-10 09:04:07
4	Резистор 10кОм (Компонент набора)	\N	2026-06-10 09:04:07	2026-06-10 09:04:07
1	Микроконтроллер ESP32 (Компонент набора)	rfd	2026-06-10 09:04:07	2026-06-10 10:26:50
\.


--
-- Data for Name: kits; Type: TABLE DATA; Schema: public; Owner: inventory_user
--

COPY public.kits (id, number, branch_id, created_at, updated_at) FROM stdin;
2	KIT-MSK-102	2	2026-06-10 09:04:07	2026-06-10 09:04:07
1	KIT-SPB-001dfdfgdf	1	2026-06-10 09:04:07	2026-06-10 11:06:00
\.


--
-- Data for Name: migration; Type: TABLE DATA; Schema: public; Owner: inventory_user
--

COPY public.migration (version, apply_time) FROM stdin;
m000000_000000_base	1781179050
m260611_115614_create_dashboard_users_table	1781179311
m260611_120918_create_posts_table	1781185989
m260611_135210_create_branches_table	1781186377
\.


--
-- Data for Name: migrations; Type: TABLE DATA; Schema: public; Owner: inventory_user
--

COPY public.migrations (id, migration, batch) FROM stdin;
1	0001_01_01_000000_create_branches_table	1
2	0001_01_01_000000_create_users_table	1
3	0001_01_01_000001_create_cache_table	1
4	0001_01_01_000002_create_jobs_table	1
5	2026_05_17_075640_create_part_types_table	1
6	2026_05_17_075708_create_warehouse_parts_table	1
7	2026_05_17_075757_create_projects_table	1
8	2026_05_17_075839_create_project_parts_table	1
9	2026_05_21_161637_create_kits_table	1
10	2026_05_21_161657_create_kit_items_table	1
11	2026_05_21_161721_create_kit_item_pivot_table	1
12	2026_05_21_171801_create_personal_access_tokens_table	1
13	2026_05_21_193639_create_warehouse_kits_table	1
\.


--
-- Data for Name: part_types; Type: TABLE DATA; Schema: public; Owner: inventory_user
--

COPY public.part_types (id, name, comment, created_at, updated_at) FROM stdin;
1	Микроконтроллер ESP32	Основной управляющий чип	2026-06-10 09:04:07	2026-06-10 09:04:07
2	Сервопривод SG90	Для поворотных механизмов	2026-06-10 09:04:07	2026-06-10 09:04:07
3	Дисплей OLED 0.96	Экран вывода информации	2026-06-10 09:04:07	2026-06-10 09:04:07
4	Резистор 10кОм	Глобальный расходник	2026-06-10 09:04:07	2026-06-10 09:04:07
\.


--
-- Data for Name: personal_access_tokens; Type: TABLE DATA; Schema: public; Owner: inventory_user
--

COPY public.personal_access_tokens (id, tokenable_type, tokenable_id, name, token, abilities, last_used_at, expires_at, created_at, updated_at) FROM stdin;
5	App\\Models\\User	3	auth_token	d0e236c16200c54e186c2d2481ef5d9724d2a679bfbeda5448839d8efe018df6	["*"]	2026-06-11 14:26:30	\N	2026-06-11 14:22:29	2026-06-11 14:26:30
2	App\\Models\\User	3	auth_token	ae40485ee7208cff4c816d144cd4f78d1855d6e015d48bb40520b73bb56cf64d	["*"]	2026-06-10 09:13:49	\N	2026-06-10 09:04:32	2026-06-10 09:13:49
3	App\\Models\\User	2	auth_token	677755292a15321f2e83a6773929b2eda02d35b616ba396a5645cfa2a6af1c0c	["*"]	2026-06-21 06:05:10	\N	2026-06-10 09:12:46	2026-06-21 06:05:10
4	App\\Models\\User	3	auth_token	939cc6bef51594ba68879dc72d57b4605e80419be3be6597514730239c076d56	["*"]	\N	\N	2026-06-11 13:32:59	2026-06-11 13:32:59
6	App\\Models\\User	3	auth_token	dcb6fd69c7d8d27594caa3162f8d77cefb548bf5b65006291d3a67edd4e5ceb8	["*"]	2026-06-21 06:36:56	\N	2026-06-21 05:52:04	2026-06-21 06:36:56
1	App\\Models\\User	1	auth_token	db63bc251636a865c32d11740d35bcd39d85b5d3ed12db778ebd9ad4e4fbc591	["*"]	2026-06-21 06:37:02	\N	2026-06-10 09:04:20	2026-06-21 06:37:02
\.


--
-- Data for Name: project_parts; Type: TABLE DATA; Schema: public; Owner: inventory_user
--

COPY public.project_parts (id, part_type_id, project_id, count, is_available, created_at, updated_at) FROM stdin;
6	4	2	34534	f	2026-06-10 09:04:52	2026-06-10 09:09:43
7	1	2	34534	t	2026-06-10 09:09:43	2026-06-10 09:09:43
8	2	2	34534	f	2026-06-10 09:09:43	2026-06-10 09:09:43
9	3	2	34534	f	2026-06-10 09:09:43	2026-06-10 09:09:43
10	3	3	1	t	2026-06-10 09:11:12	2026-06-10 09:11:12
12	1	4	1	t	2026-06-10 10:22:39	2026-06-10 10:22:48
11	3	4	1	f	2026-06-10 10:22:32	2026-06-10 10:22:48
13	2	4	1	t	2026-06-10 10:22:48	2026-06-10 10:22:48
14	4	4	1	t	2026-06-10 10:22:48	2026-06-10 10:22:48
1	1	1	1	t	2026-06-10 09:04:07	2026-06-10 10:57:00
2	3	1	1	f	2026-06-10 09:04:07	2026-06-10 10:57:00
3	4	1	1	f	2026-06-10 09:04:07	2026-06-10 10:57:00
\.


--
-- Data for Name: projects; Type: TABLE DATA; Schema: public; Owner: inventory_user
--

COPY public.projects (id, branch_id, name, difficulty_level, created_at, updated_at) FROM stdin;
2	2	Манипулятор МСК	low	2026-06-10 09:04:07	2026-06-10 09:04:42
3	2	Бесполезная коробка	medium	2026-06-10 09:11:12	2026-06-10 09:11:12
4	1	3	medium	2026-06-10 10:22:32	2026-06-10 10:22:32
1	1	Метеостанция СПБ	low	2026-06-10 09:04:07	2026-06-10 10:57:00
\.


--
-- Data for Name: users; Type: TABLE DATA; Schema: public; Owner: inventory_user
--

COPY public.users (id, name, username, password, role, branch_id, remember_token, created_at, updated_at) FROM stdin;
1	Главный Суперадмин	superadmin	$2y$12$M18.ItcDxWkcfQ/hWVctWeLokh8//NtWe4wayeGjXGXfcUhdeqBxO	superadmin	\N	\N	2026-06-10 09:04:06	2026-06-10 09:04:06
3	Иван (Админ МСК)	admin_msk	$2y$12$u.FwtFy4zpaYr4X1n8ggOOZhK1qsBVlVgCqblzql8MnKOObtRthsm	admin	2	\N	2026-06-10 09:04:07	2026-06-10 09:04:27
2	Алексей (Админ СПБ)	admin_spb	$2y$12$wXa3p6qrtzj8ztXE1lnAQuyOUIAoM88P1ebN2hhcp7AMCSRKhPzzC	admin	1	\N	2026-06-10 09:04:06	2026-06-10 09:12:42
\.


--
-- Data for Name: warehouse_kits; Type: TABLE DATA; Schema: public; Owner: inventory_user
--

COPY public.warehouse_kits (id, branch_id, kit_id, count, created_at, updated_at) FROM stdin;
1	1	3	188	2026-06-10 10:21:15	2026-06-10 10:44:47
2	1	2	156	2026-06-10 10:44:56	2026-06-10 10:44:56
\.


--
-- Data for Name: warehouse_parts; Type: TABLE DATA; Schema: public; Owner: inventory_user
--

COPY public.warehouse_parts (id, branch_id, part_type_id, count, created_at, updated_at) FROM stdin;
1	1	1	150	2026-06-10 09:04:07	2026-06-10 09:04:07
2	1	3	80	2026-06-10 09:04:07	2026-06-10 09:04:07
3	1	4	1000	2026-06-10 09:04:07	2026-06-10 09:04:07
4	2	2	200	2026-06-10 09:04:07	2026-06-10 09:04:07
5	2	4	2500	2026-06-10 09:04:07	2026-06-10 09:04:07
\.


--
-- Name: branches_id_seq; Type: SEQUENCE SET; Schema: public; Owner: inventory_user
--

SELECT pg_catalog.setval('public.branches_id_seq', 4, true);


--
-- Name: dashboard_branches_id_seq; Type: SEQUENCE SET; Schema: public; Owner: inventory_user
--

SELECT pg_catalog.setval('public.dashboard_branches_id_seq', 1, false);


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: inventory_user
--

SELECT pg_catalog.setval('public.failed_jobs_id_seq', 1, false);


--
-- Name: jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: inventory_user
--

SELECT pg_catalog.setval('public.jobs_id_seq', 1, false);


--
-- Name: kit_item_pivot_id_seq; Type: SEQUENCE SET; Schema: public; Owner: inventory_user
--

SELECT pg_catalog.setval('public.kit_item_pivot_id_seq', 5, true);


--
-- Name: kit_items_id_seq; Type: SEQUENCE SET; Schema: public; Owner: inventory_user
--

SELECT pg_catalog.setval('public.kit_items_id_seq', 5, true);


--
-- Name: kits_id_seq; Type: SEQUENCE SET; Schema: public; Owner: inventory_user
--

SELECT pg_catalog.setval('public.kits_id_seq', 2, true);


--
-- Name: migrations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: inventory_user
--

SELECT pg_catalog.setval('public.migrations_id_seq', 13, true);


--
-- Name: part_types_id_seq; Type: SEQUENCE SET; Schema: public; Owner: inventory_user
--

SELECT pg_catalog.setval('public.part_types_id_seq', 6, true);


--
-- Name: personal_access_tokens_id_seq; Type: SEQUENCE SET; Schema: public; Owner: inventory_user
--

SELECT pg_catalog.setval('public.personal_access_tokens_id_seq', 6, true);


--
-- Name: project_parts_id_seq; Type: SEQUENCE SET; Schema: public; Owner: inventory_user
--

SELECT pg_catalog.setval('public.project_parts_id_seq', 14, true);


--
-- Name: projects_id_seq; Type: SEQUENCE SET; Schema: public; Owner: inventory_user
--

SELECT pg_catalog.setval('public.projects_id_seq', 4, true);


--
-- Name: users_id_seq; Type: SEQUENCE SET; Schema: public; Owner: inventory_user
--

SELECT pg_catalog.setval('public.users_id_seq', 3, true);


--
-- Name: warehouse_kits_id_seq; Type: SEQUENCE SET; Schema: public; Owner: inventory_user
--

SELECT pg_catalog.setval('public.warehouse_kits_id_seq', 2, true);


--
-- Name: warehouse_parts_id_seq; Type: SEQUENCE SET; Schema: public; Owner: inventory_user
--

SELECT pg_catalog.setval('public.warehouse_parts_id_seq', 5, true);


--
-- Name: branches branches_pkey; Type: CONSTRAINT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.branches
    ADD CONSTRAINT branches_pkey PRIMARY KEY (id);


--
-- Name: cache_locks cache_locks_pkey; Type: CONSTRAINT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.cache_locks
    ADD CONSTRAINT cache_locks_pkey PRIMARY KEY (key);


--
-- Name: cache cache_pkey; Type: CONSTRAINT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.cache
    ADD CONSTRAINT cache_pkey PRIMARY KEY (key);


--
-- Name: dashboard_branches dashboard_branches_pkey; Type: CONSTRAINT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.dashboard_branches
    ADD CONSTRAINT dashboard_branches_pkey PRIMARY KEY (id);


--
-- Name: failed_jobs failed_jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_pkey PRIMARY KEY (id);


--
-- Name: failed_jobs failed_jobs_uuid_unique; Type: CONSTRAINT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_uuid_unique UNIQUE (uuid);


--
-- Name: job_batches job_batches_pkey; Type: CONSTRAINT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.job_batches
    ADD CONSTRAINT job_batches_pkey PRIMARY KEY (id);


--
-- Name: jobs jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.jobs
    ADD CONSTRAINT jobs_pkey PRIMARY KEY (id);


--
-- Name: kit_item_pivot kit_item_pivot_pkey; Type: CONSTRAINT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.kit_item_pivot
    ADD CONSTRAINT kit_item_pivot_pkey PRIMARY KEY (id);


--
-- Name: kit_items kit_items_pkey; Type: CONSTRAINT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.kit_items
    ADD CONSTRAINT kit_items_pkey PRIMARY KEY (id);


--
-- Name: kits kits_pkey; Type: CONSTRAINT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.kits
    ADD CONSTRAINT kits_pkey PRIMARY KEY (id);


--
-- Name: migration migration_pkey; Type: CONSTRAINT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.migration
    ADD CONSTRAINT migration_pkey PRIMARY KEY (version);


--
-- Name: migrations migrations_pkey; Type: CONSTRAINT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.migrations
    ADD CONSTRAINT migrations_pkey PRIMARY KEY (id);


--
-- Name: part_types part_types_pkey; Type: CONSTRAINT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.part_types
    ADD CONSTRAINT part_types_pkey PRIMARY KEY (id);


--
-- Name: personal_access_tokens personal_access_tokens_pkey; Type: CONSTRAINT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.personal_access_tokens
    ADD CONSTRAINT personal_access_tokens_pkey PRIMARY KEY (id);


--
-- Name: personal_access_tokens personal_access_tokens_token_unique; Type: CONSTRAINT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.personal_access_tokens
    ADD CONSTRAINT personal_access_tokens_token_unique UNIQUE (token);


--
-- Name: project_parts project_parts_pkey; Type: CONSTRAINT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.project_parts
    ADD CONSTRAINT project_parts_pkey PRIMARY KEY (id);


--
-- Name: projects projects_pkey; Type: CONSTRAINT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.projects
    ADD CONSTRAINT projects_pkey PRIMARY KEY (id);


--
-- Name: users users_pkey; Type: CONSTRAINT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (id);


--
-- Name: users users_username_unique; Type: CONSTRAINT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_username_unique UNIQUE (username);


--
-- Name: warehouse_kits warehouse_kits_pkey; Type: CONSTRAINT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.warehouse_kits
    ADD CONSTRAINT warehouse_kits_pkey PRIMARY KEY (id);


--
-- Name: warehouse_parts warehouse_parts_pkey; Type: CONSTRAINT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.warehouse_parts
    ADD CONSTRAINT warehouse_parts_pkey PRIMARY KEY (id);


--
-- Name: cache_expiration_index; Type: INDEX; Schema: public; Owner: inventory_user
--

CREATE INDEX cache_expiration_index ON public.cache USING btree (expiration);


--
-- Name: cache_locks_expiration_index; Type: INDEX; Schema: public; Owner: inventory_user
--

CREATE INDEX cache_locks_expiration_index ON public.cache_locks USING btree (expiration);


--
-- Name: failed_jobs_connection_queue_failed_at_index; Type: INDEX; Schema: public; Owner: inventory_user
--

CREATE INDEX failed_jobs_connection_queue_failed_at_index ON public.failed_jobs USING btree (connection, queue, failed_at);


--
-- Name: jobs_queue_index; Type: INDEX; Schema: public; Owner: inventory_user
--

CREATE INDEX jobs_queue_index ON public.jobs USING btree (queue);


--
-- Name: personal_access_tokens_expires_at_index; Type: INDEX; Schema: public; Owner: inventory_user
--

CREATE INDEX personal_access_tokens_expires_at_index ON public.personal_access_tokens USING btree (expires_at);


--
-- Name: personal_access_tokens_tokenable_type_tokenable_id_index; Type: INDEX; Schema: public; Owner: inventory_user
--

CREATE INDEX personal_access_tokens_tokenable_type_tokenable_id_index ON public.personal_access_tokens USING btree (tokenable_type, tokenable_id);


--
-- Name: kit_item_pivot kit_item_pivot_kit_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.kit_item_pivot
    ADD CONSTRAINT kit_item_pivot_kit_id_foreign FOREIGN KEY (kit_id) REFERENCES public.kits(id) ON DELETE CASCADE;


--
-- Name: kit_item_pivot kit_item_pivot_kit_item_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.kit_item_pivot
    ADD CONSTRAINT kit_item_pivot_kit_item_id_foreign FOREIGN KEY (kit_item_id) REFERENCES public.kit_items(id) ON DELETE CASCADE;


--
-- Name: kits kits_branch_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.kits
    ADD CONSTRAINT kits_branch_id_foreign FOREIGN KEY (branch_id) REFERENCES public.branches(id) ON DELETE CASCADE;


--
-- Name: project_parts project_parts_part_type_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.project_parts
    ADD CONSTRAINT project_parts_part_type_id_foreign FOREIGN KEY (part_type_id) REFERENCES public.part_types(id) ON DELETE CASCADE;


--
-- Name: project_parts project_parts_project_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.project_parts
    ADD CONSTRAINT project_parts_project_id_foreign FOREIGN KEY (project_id) REFERENCES public.projects(id) ON DELETE CASCADE;


--
-- Name: projects projects_branch_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.projects
    ADD CONSTRAINT projects_branch_id_foreign FOREIGN KEY (branch_id) REFERENCES public.branches(id) ON DELETE CASCADE;


--
-- Name: users users_branch_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_branch_id_foreign FOREIGN KEY (branch_id) REFERENCES public.branches(id) ON DELETE SET NULL;


--
-- Name: warehouse_kits warehouse_kits_branch_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.warehouse_kits
    ADD CONSTRAINT warehouse_kits_branch_id_foreign FOREIGN KEY (branch_id) REFERENCES public.branches(id) ON DELETE CASCADE;


--
-- Name: warehouse_kits warehouse_kits_kit_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.warehouse_kits
    ADD CONSTRAINT warehouse_kits_kit_id_foreign FOREIGN KEY (kit_id) REFERENCES public.kit_items(id) ON DELETE CASCADE;


--
-- Name: warehouse_parts warehouse_parts_branch_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.warehouse_parts
    ADD CONSTRAINT warehouse_parts_branch_id_foreign FOREIGN KEY (branch_id) REFERENCES public.branches(id) ON DELETE CASCADE;


--
-- Name: warehouse_parts warehouse_parts_part_type_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: inventory_user
--

ALTER TABLE ONLY public.warehouse_parts
    ADD CONSTRAINT warehouse_parts_part_type_id_foreign FOREIGN KEY (part_type_id) REFERENCES public.part_types(id) ON DELETE CASCADE;


--
-- Name: DEFAULT PRIVILEGES FOR TABLES; Type: DEFAULT ACL; Schema: public; Owner: postgres
--

ALTER DEFAULT PRIVILEGES FOR ROLE postgres IN SCHEMA public GRANT ALL ON TABLES TO inventory_user;


--
-- PostgreSQL database dump complete
--

\unrestrict ZIFDD1Ad859beD1rskd77fOw6lI6O11EAvz0DBUKmse563cmCuhrYGhqZhV0aah

