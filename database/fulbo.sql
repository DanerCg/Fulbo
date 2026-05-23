--
-- PostgreSQL database dump
--

-- Dumped from database version 17.5
-- Dumped by pg_dump version 17.5

-- Started on 2026-05-23 17:07:05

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

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- TOC entry 245 (class 1259 OID 65875)
-- Name: alineaciones; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.alineaciones (
    id bigint NOT NULL,
    user_id bigint NOT NULL,
    nombre character varying(255) NOT NULL,
    descripcion text,
    formacion character varying(255),
    posiciones json,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.alineaciones OWNER TO postgres;

--
-- TOC entry 244 (class 1259 OID 65874)
-- Name: alineaciones_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.alineaciones_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.alineaciones_id_seq OWNER TO postgres;

--
-- TOC entry 5303 (class 0 OID 0)
-- Dependencies: 244
-- Name: alineaciones_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.alineaciones_id_seq OWNED BY public.alineaciones.id;


--
-- TOC entry 233 (class 1259 OID 49246)
-- Name: analisis_tacticos; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.analisis_tacticos (
    id bigint NOT NULL,
    user_id bigint NOT NULL,
    equipo_propietario character varying(255) NOT NULL,
    descripcion text NOT NULL,
    recomendaciones text,
    fecha date,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.analisis_tacticos OWNER TO postgres;

--
-- TOC entry 232 (class 1259 OID 49245)
-- Name: analisis_tacticos_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.analisis_tacticos_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.analisis_tacticos_id_seq OWNER TO postgres;

--
-- TOC entry 5304 (class 0 OID 0)
-- Dependencies: 232
-- Name: analisis_tacticos_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.analisis_tacticos_id_seq OWNED BY public.analisis_tacticos.id;


--
-- TOC entry 243 (class 1259 OID 49330)
-- Name: comparaciones; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.comparaciones (
    id bigint NOT NULL,
    equipo_a character varying(255) NOT NULL,
    equipo_b character varying(255) NOT NULL,
    estadisticas json,
    fecha date,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.comparaciones OWNER TO postgres;

--
-- TOC entry 242 (class 1259 OID 49329)
-- Name: comparaciones_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.comparaciones_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.comparaciones_id_seq OWNER TO postgres;

--
-- TOC entry 5305 (class 0 OID 0)
-- Dependencies: 242
-- Name: comparaciones_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.comparaciones_id_seq OWNED BY public.comparaciones.id;


--
-- TOC entry 281 (class 1259 OID 139874)
-- Name: competicion_equipo; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.competicion_equipo (
    id bigint NOT NULL,
    competicion_id bigint NOT NULL,
    equipo_id bigint NOT NULL,
    estado character varying(30) DEFAULT 'inscrito'::character varying NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.competicion_equipo OWNER TO postgres;

--
-- TOC entry 280 (class 1259 OID 139873)
-- Name: competicion_equipo_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.competicion_equipo_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.competicion_equipo_id_seq OWNER TO postgres;

--
-- TOC entry 5306 (class 0 OID 0)
-- Dependencies: 280
-- Name: competicion_equipo_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.competicion_equipo_id_seq OWNED BY public.competicion_equipo.id;


--
-- TOC entry 271 (class 1259 OID 123422)
-- Name: competiciones; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.competiciones (
    id bigint NOT NULL,
    nombre character varying(255) NOT NULL,
    temporada character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    imagen character varying(255),
    federacion_id bigint,
    division_id bigint,
    confederacion_id bigint,
    formato character varying(20) DEFAULT 'liga'::character varying NOT NULL,
    formato_extra character varying(50),
    nivel_minimo smallint,
    nivel_maximo smallint,
    es_oficial boolean DEFAULT true NOT NULL,
    es_internacional boolean DEFAULT false NOT NULL
);


ALTER TABLE public.competiciones OWNER TO postgres;

--
-- TOC entry 270 (class 1259 OID 123421)
-- Name: competiciones_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.competiciones_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.competiciones_id_seq OWNER TO postgres;

--
-- TOC entry 5307 (class 0 OID 0)
-- Dependencies: 270
-- Name: competiciones_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.competiciones_id_seq OWNED BY public.competiciones.id;


--
-- TOC entry 279 (class 1259 OID 139851)
-- Name: confederaciones; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.confederaciones (
    id bigint NOT NULL,
    nombre character varying(255) NOT NULL,
    codigo character varying(20) NOT NULL,
    region character varying(255),
    logo character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.confederaciones OWNER TO postgres;

--
-- TOC entry 278 (class 1259 OID 139850)
-- Name: confederaciones_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.confederaciones_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.confederaciones_id_seq OWNER TO postgres;

--
-- TOC entry 5308 (class 0 OID 0)
-- Dependencies: 278
-- Name: confederaciones_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.confederaciones_id_seq OWNED BY public.confederaciones.id;


--
-- TOC entry 277 (class 1259 OID 139820)
-- Name: divisiones; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.divisiones (
    id bigint NOT NULL,
    federacion_id bigint NOT NULL,
    nombre character varying(255) NOT NULL,
    categoria character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    nivel smallint DEFAULT '1'::smallint NOT NULL
);


ALTER TABLE public.divisiones OWNER TO postgres;

--
-- TOC entry 276 (class 1259 OID 139819)
-- Name: divisiones_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.divisiones_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.divisiones_id_seq OWNER TO postgres;

--
-- TOC entry 5309 (class 0 OID 0)
-- Dependencies: 276
-- Name: divisiones_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.divisiones_id_seq OWNED BY public.divisiones.id;


--
-- TOC entry 259 (class 1259 OID 107038)
-- Name: equipos; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.equipos (
    id bigint NOT NULL,
    nombre character varying(255) NOT NULL,
    ciudad character varying(255),
    entrenador character varying(255),
    logo character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    federacion_id bigint,
    division_id bigint,
    user_id bigint,
    tacticas_ia_id integer
);


ALTER TABLE public.equipos OWNER TO postgres;

--
-- TOC entry 258 (class 1259 OID 107037)
-- Name: equipos_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.equipos_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.equipos_id_seq OWNER TO postgres;

--
-- TOC entry 5310 (class 0 OID 0)
-- Dependencies: 258
-- Name: equipos_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.equipos_id_seq OWNED BY public.equipos.id;


--
-- TOC entry 285 (class 1259 OID 180766)
-- Name: estadios; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.estadios (
    id bigint NOT NULL,
    nombre character varying(255) NOT NULL,
    ciudad character varying(255) NOT NULL,
    pais character varying(100) NOT NULL,
    imagen character varying(255),
    equipo_id bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.estadios OWNER TO postgres;

--
-- TOC entry 284 (class 1259 OID 180765)
-- Name: estadios_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.estadios_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.estadios_id_seq OWNER TO postgres;

--
-- TOC entry 5311 (class 0 OID 0)
-- Dependencies: 284
-- Name: estadios_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.estadios_id_seq OWNED BY public.estadios.id;


--
-- TOC entry 257 (class 1259 OID 90460)
-- Name: estadisticas_jugador_partido; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.estadisticas_jugador_partido (
    id bigint NOT NULL,
    jugador_id bigint NOT NULL,
    tipo_estadistica_id bigint NOT NULL,
    valor character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    partido_id bigint
);


ALTER TABLE public.estadisticas_jugador_partido OWNER TO postgres;

--
-- TOC entry 256 (class 1259 OID 90459)
-- Name: estadisticas_jugador_partido_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.estadisticas_jugador_partido_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.estadisticas_jugador_partido_id_seq OWNER TO postgres;

--
-- TOC entry 5312 (class 0 OID 0)
-- Dependencies: 256
-- Name: estadisticas_jugador_partido_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.estadisticas_jugador_partido_id_seq OWNED BY public.estadisticas_jugador_partido.id;


--
-- TOC entry 263 (class 1259 OID 107067)
-- Name: estilos_defensivos; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.estilos_defensivos (
    id bigint NOT NULL,
    nombre character varying(255) NOT NULL,
    descripcion text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.estilos_defensivos OWNER TO postgres;

--
-- TOC entry 262 (class 1259 OID 107066)
-- Name: estilos_defensivos_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.estilos_defensivos_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.estilos_defensivos_id_seq OWNER TO postgres;

--
-- TOC entry 5313 (class 0 OID 0)
-- Dependencies: 262
-- Name: estilos_defensivos_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.estilos_defensivos_id_seq OWNED BY public.estilos_defensivos.id;


--
-- TOC entry 261 (class 1259 OID 107058)
-- Name: estilos_ofensivos; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.estilos_ofensivos (
    id bigint NOT NULL,
    nombre character varying(255) NOT NULL,
    descripcion text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.estilos_ofensivos OWNER TO postgres;

--
-- TOC entry 260 (class 1259 OID 107057)
-- Name: estilos_ofensivos_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.estilos_ofensivos_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.estilos_ofensivos_id_seq OWNER TO postgres;

--
-- TOC entry 5314 (class 0 OID 0)
-- Dependencies: 260
-- Name: estilos_ofensivos_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.estilos_ofensivos_id_seq OWNED BY public.estilos_ofensivos.id;


--
-- TOC entry 223 (class 1259 OID 49181)
-- Name: failed_jobs; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.failed_jobs (
    id bigint NOT NULL,
    uuid character varying(255) NOT NULL,
    connection text NOT NULL,
    queue text NOT NULL,
    payload text NOT NULL,
    exception text NOT NULL,
    failed_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


ALTER TABLE public.failed_jobs OWNER TO postgres;

--
-- TOC entry 222 (class 1259 OID 49180)
-- Name: failed_jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.failed_jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.failed_jobs_id_seq OWNER TO postgres;

--
-- TOC entry 5315 (class 0 OID 0)
-- Dependencies: 222
-- Name: failed_jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.failed_jobs_id_seq OWNED BY public.failed_jobs.id;


--
-- TOC entry 275 (class 1259 OID 139806)
-- Name: federaciones; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.federaciones (
    id bigint NOT NULL,
    nombre character varying(255) NOT NULL,
    pais character varying(255),
    sigla character varying(255),
    logo character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    divisiones text,
    confederacion_id bigint
);


ALTER TABLE public.federaciones OWNER TO postgres;

--
-- TOC entry 274 (class 1259 OID 139805)
-- Name: federaciones_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.federaciones_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.federaciones_id_seq OWNER TO postgres;

--
-- TOC entry 5316 (class 0 OID 0)
-- Dependencies: 274
-- Name: federaciones_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.federaciones_id_seq OWNED BY public.federaciones.id;


--
-- TOC entry 241 (class 1259 OID 49311)
-- Name: foro_comentarios; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.foro_comentarios (
    id bigint NOT NULL,
    post_id bigint NOT NULL,
    user_id bigint NOT NULL,
    contenido text NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.foro_comentarios OWNER TO postgres;

--
-- TOC entry 240 (class 1259 OID 49310)
-- Name: foro_comentarios_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.foro_comentarios_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.foro_comentarios_id_seq OWNER TO postgres;

--
-- TOC entry 5317 (class 0 OID 0)
-- Dependencies: 240
-- Name: foro_comentarios_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.foro_comentarios_id_seq OWNED BY public.foro_comentarios.id;


--
-- TOC entry 239 (class 1259 OID 49297)
-- Name: foro_posts; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.foro_posts (
    id bigint NOT NULL,
    user_id bigint NOT NULL,
    titulo character varying(255) NOT NULL,
    contenido text NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.foro_posts OWNER TO postgres;

--
-- TOC entry 238 (class 1259 OID 49296)
-- Name: foro_posts_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.foro_posts_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.foro_posts_id_seq OWNER TO postgres;

--
-- TOC entry 5318 (class 0 OID 0)
-- Dependencies: 238
-- Name: foro_posts_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.foro_posts_id_seq OWNED BY public.foro_posts.id;


--
-- TOC entry 237 (class 1259 OID 49288)
-- Name: historial_enfrentamientos; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.historial_enfrentamientos (
    id bigint NOT NULL,
    equipo_local character varying(255) NOT NULL,
    equipo_visitante character varying(255) NOT NULL,
    fecha date NOT NULL,
    resultado character varying(255),
    notas text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.historial_enfrentamientos OWNER TO postgres;

--
-- TOC entry 236 (class 1259 OID 49287)
-- Name: historial_enfrentamientos_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.historial_enfrentamientos_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.historial_enfrentamientos_id_seq OWNER TO postgres;

--
-- TOC entry 5319 (class 0 OID 0)
-- Dependencies: 236
-- Name: historial_enfrentamientos_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.historial_enfrentamientos_id_seq OWNED BY public.historial_enfrentamientos.id;


--
-- TOC entry 267 (class 1259 OID 107093)
-- Name: instrucciones_individuales; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.instrucciones_individuales (
    id bigint NOT NULL,
    tactica_predefinida_id bigint NOT NULL,
    jugador_id bigint NOT NULL,
    instruccion text NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.instrucciones_individuales OWNER TO postgres;

--
-- TOC entry 266 (class 1259 OID 107092)
-- Name: instrucciones_individuales_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.instrucciones_individuales_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.instrucciones_individuales_id_seq OWNER TO postgres;

--
-- TOC entry 5320 (class 0 OID 0)
-- Dependencies: 266
-- Name: instrucciones_individuales_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.instrucciones_individuales_id_seq OWNED BY public.instrucciones_individuales.id;


--
-- TOC entry 269 (class 1259 OID 107112)
-- Name: instrucciones_portero; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.instrucciones_portero (
    id bigint NOT NULL,
    tactica_predefinida_id bigint NOT NULL,
    tipo_instruccion character varying(255) NOT NULL,
    valor character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.instrucciones_portero OWNER TO postgres;

--
-- TOC entry 268 (class 1259 OID 107111)
-- Name: instrucciones_portero_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.instrucciones_portero_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.instrucciones_portero_id_seq OWNER TO postgres;

--
-- TOC entry 5321 (class 0 OID 0)
-- Dependencies: 268
-- Name: instrucciones_portero_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.instrucciones_portero_id_seq OWNED BY public.instrucciones_portero.id;


--
-- TOC entry 249 (class 1259 OID 65896)
-- Name: jugadores; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.jugadores (
    id bigint NOT NULL,
    nombre character varying(255) NOT NULL,
    apellido character varying(255) NOT NULL,
    tipo_jugador_id bigint NOT NULL,
    habilidades json,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    equipo_id bigint,
    nacionalidad character varying(80),
    seleccion_id bigint,
    foto character varying(255)
);


ALTER TABLE public.jugadores OWNER TO postgres;

--
-- TOC entry 248 (class 1259 OID 65895)
-- Name: jugadores_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.jugadores_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.jugadores_id_seq OWNER TO postgres;

--
-- TOC entry 5322 (class 0 OID 0)
-- Dependencies: 248
-- Name: jugadores_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.jugadores_id_seq OWNED BY public.jugadores.id;


--
-- TOC entry 218 (class 1259 OID 49156)
-- Name: migrations; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.migrations (
    id integer NOT NULL,
    migration character varying(255) NOT NULL,
    batch integer NOT NULL
);


ALTER TABLE public.migrations OWNER TO postgres;

--
-- TOC entry 217 (class 1259 OID 49155)
-- Name: migrations_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.migrations_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.migrations_id_seq OWNER TO postgres;

--
-- TOC entry 5323 (class 0 OID 0)
-- Dependencies: 217
-- Name: migrations_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.migrations_id_seq OWNED BY public.migrations.id;


--
-- TOC entry 273 (class 1259 OID 123431)
-- Name: partidos; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.partidos (
    id bigint NOT NULL,
    competicion_id bigint NOT NULL,
    equipo_local_id bigint NOT NULL,
    equipo_visitante_id bigint NOT NULL,
    fecha timestamp(0) without time zone,
    estadio character varying(255),
    fase character varying(255),
    estado_partido character varying(255) DEFAULT 'programado'::character varying NOT NULL,
    marcador_local integer,
    marcador_visitante integer,
    notas text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT partidos_estado_partido_check CHECK (((estado_partido)::text = ANY ((ARRAY['programado'::character varying, 'en_juego'::character varying, 'finalizado'::character varying])::text[])))
);


ALTER TABLE public.partidos OWNER TO postgres;

--
-- TOC entry 272 (class 1259 OID 123430)
-- Name: partidos_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.partidos_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.partidos_id_seq OWNER TO postgres;

--
-- TOC entry 5324 (class 0 OID 0)
-- Dependencies: 272
-- Name: partidos_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.partidos_id_seq OWNED BY public.partidos.id;


--
-- TOC entry 221 (class 1259 OID 49173)
-- Name: password_reset_tokens; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.password_reset_tokens (
    email character varying(255) NOT NULL,
    token character varying(255) NOT NULL,
    created_at timestamp(0) without time zone
);


ALTER TABLE public.password_reset_tokens OWNER TO postgres;

--
-- TOC entry 229 (class 1259 OID 49214)
-- Name: permisos; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.permisos (
    id bigint NOT NULL,
    nombre character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.permisos OWNER TO postgres;

--
-- TOC entry 228 (class 1259 OID 49213)
-- Name: permisos_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.permisos_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.permisos_id_seq OWNER TO postgres;

--
-- TOC entry 5325 (class 0 OID 0)
-- Dependencies: 228
-- Name: permisos_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.permisos_id_seq OWNED BY public.permisos.id;


--
-- TOC entry 225 (class 1259 OID 49193)
-- Name: personal_access_tokens; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.personal_access_tokens (
    id bigint NOT NULL,
    tokenable_type character varying(255) NOT NULL,
    tokenable_id bigint NOT NULL,
    name character varying(255) NOT NULL,
    token character varying(64) NOT NULL,
    abilities text,
    last_used_at timestamp(0) without time zone,
    expires_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.personal_access_tokens OWNER TO postgres;

--
-- TOC entry 224 (class 1259 OID 49192)
-- Name: personal_access_tokens_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.personal_access_tokens_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.personal_access_tokens_id_seq OWNER TO postgres;

--
-- TOC entry 5326 (class 0 OID 0)
-- Dependencies: 224
-- Name: personal_access_tokens_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.personal_access_tokens_id_seq OWNED BY public.personal_access_tokens.id;


--
-- TOC entry 235 (class 1259 OID 49260)
-- Name: rivales; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.rivales (
    id bigint NOT NULL,
    analisis_id bigint NOT NULL,
    nombre_equipo character varying(255) NOT NULL,
    estilo_juego text,
    puntos_fuertes text,
    puntos_debiles text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.rivales OWNER TO postgres;

--
-- TOC entry 234 (class 1259 OID 49259)
-- Name: rivales_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.rivales_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.rivales_id_seq OWNER TO postgres;

--
-- TOC entry 5327 (class 0 OID 0)
-- Dependencies: 234
-- Name: rivales_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.rivales_id_seq OWNED BY public.rivales.id;


--
-- TOC entry 231 (class 1259 OID 49223)
-- Name: role_permiso; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.role_permiso (
    id bigint NOT NULL,
    role_id bigint NOT NULL,
    permiso_id bigint NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.role_permiso OWNER TO postgres;

--
-- TOC entry 230 (class 1259 OID 49222)
-- Name: role_permiso_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.role_permiso_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.role_permiso_id_seq OWNER TO postgres;

--
-- TOC entry 5328 (class 0 OID 0)
-- Dependencies: 230
-- Name: role_permiso_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.role_permiso_id_seq OWNED BY public.role_permiso.id;


--
-- TOC entry 227 (class 1259 OID 49205)
-- Name: roles; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.roles (
    id bigint NOT NULL,
    nombre character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.roles OWNER TO postgres;

--
-- TOC entry 265 (class 1259 OID 107076)
-- Name: roles_balon_parado; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.roles_balon_parado (
    id bigint NOT NULL,
    tactica_predefinida_id bigint NOT NULL,
    jugador_id bigint NOT NULL,
    tipo_rol character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.roles_balon_parado OWNER TO postgres;

--
-- TOC entry 264 (class 1259 OID 107075)
-- Name: roles_balon_parado_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.roles_balon_parado_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.roles_balon_parado_id_seq OWNER TO postgres;

--
-- TOC entry 5329 (class 0 OID 0)
-- Dependencies: 264
-- Name: roles_balon_parado_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.roles_balon_parado_id_seq OWNED BY public.roles_balon_parado.id;


--
-- TOC entry 226 (class 1259 OID 49204)
-- Name: roles_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.roles_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.roles_id_seq OWNER TO postgres;

--
-- TOC entry 5330 (class 0 OID 0)
-- Dependencies: 226
-- Name: roles_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.roles_id_seq OWNED BY public.roles.id;


--
-- TOC entry 283 (class 1259 OID 164382)
-- Name: selecciones; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.selecciones (
    id bigint NOT NULL,
    nombre character varying(255) NOT NULL,
    pais character varying(255) NOT NULL,
    codigo_fifa character varying(3),
    entrenador character varying(255),
    confederacion_id bigint,
    bandera character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.selecciones OWNER TO postgres;

--
-- TOC entry 282 (class 1259 OID 164381)
-- Name: selecciones_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.selecciones_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.selecciones_id_seq OWNER TO postgres;

--
-- TOC entry 5331 (class 0 OID 0)
-- Dependencies: 282
-- Name: selecciones_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.selecciones_id_seq OWNED BY public.selecciones.id;


--
-- TOC entry 253 (class 1259 OID 66128)
-- Name: tactica_jugador; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.tactica_jugador (
    id bigint NOT NULL,
    tactica_id bigint NOT NULL,
    jugador_id bigint NOT NULL,
    posicion character varying(50),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.tactica_jugador OWNER TO postgres;

--
-- TOC entry 252 (class 1259 OID 66127)
-- Name: tactica_jugador_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.tactica_jugador_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.tactica_jugador_id_seq OWNER TO postgres;

--
-- TOC entry 5332 (class 0 OID 0)
-- Dependencies: 252
-- Name: tactica_jugador_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.tactica_jugador_id_seq OWNED BY public.tactica_jugador.id;


--
-- TOC entry 251 (class 1259 OID 66114)
-- Name: tacticas_predefinidas; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.tacticas_predefinidas (
    id bigint NOT NULL,
    nombre character varying(255) NOT NULL,
    descripcion text,
    formacion character varying(255),
    estilo character varying(255),
    creada_por bigint NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    posiciones json,
    user_id bigint,
    linea_defensiva smallint DEFAULT '3'::smallint NOT NULL,
    estilo_ofensivo_id bigint,
    estilo_defensivo_id bigint,
    equipo_id bigint,
    alineacion_id bigint
);


ALTER TABLE public.tacticas_predefinidas OWNER TO postgres;

--
-- TOC entry 250 (class 1259 OID 66113)
-- Name: tacticas_predefinidas_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.tacticas_predefinidas_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.tacticas_predefinidas_id_seq OWNER TO postgres;

--
-- TOC entry 5333 (class 0 OID 0)
-- Dependencies: 250
-- Name: tacticas_predefinidas_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.tacticas_predefinidas_id_seq OWNED BY public.tacticas_predefinidas.id;


--
-- TOC entry 255 (class 1259 OID 90450)
-- Name: tipos_estadisticas; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.tipos_estadisticas (
    id bigint NOT NULL,
    nombre character varying(255) NOT NULL,
    tipo character varying(255) NOT NULL,
    unidad character varying(255),
    descripcion text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT tipos_estadisticas_tipo_check CHECK (((tipo)::text = ANY ((ARRAY['simple'::character varying, 'porcentaje'::character varying, 'proporcion'::character varying, 'decimal'::character varying])::text[])))
);


ALTER TABLE public.tipos_estadisticas OWNER TO postgres;

--
-- TOC entry 254 (class 1259 OID 90449)
-- Name: tipos_estadisticas_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.tipos_estadisticas_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.tipos_estadisticas_id_seq OWNER TO postgres;

--
-- TOC entry 5334 (class 0 OID 0)
-- Dependencies: 254
-- Name: tipos_estadisticas_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.tipos_estadisticas_id_seq OWNED BY public.tipos_estadisticas.id;


--
-- TOC entry 247 (class 1259 OID 65889)
-- Name: tipos_jugadores; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.tipos_jugadores (
    id bigint NOT NULL,
    nombre character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.tipos_jugadores OWNER TO postgres;

--
-- TOC entry 246 (class 1259 OID 65888)
-- Name: tipos_jugadores_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.tipos_jugadores_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.tipos_jugadores_id_seq OWNER TO postgres;

--
-- TOC entry 5335 (class 0 OID 0)
-- Dependencies: 246
-- Name: tipos_jugadores_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.tipos_jugadores_id_seq OWNED BY public.tipos_jugadores.id;


--
-- TOC entry 220 (class 1259 OID 49163)
-- Name: users; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.users (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    email character varying(255) NOT NULL,
    email_verified_at timestamp(0) without time zone,
    password character varying(255) NOT NULL,
    remember_token character varying(100),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    role_id bigint DEFAULT '3'::bigint NOT NULL,
    team_name character varying(255)
);


ALTER TABLE public.users OWNER TO postgres;

--
-- TOC entry 219 (class 1259 OID 49162)
-- Name: users_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.users_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.users_id_seq OWNER TO postgres;

--
-- TOC entry 5336 (class 0 OID 0)
-- Dependencies: 219
-- Name: users_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.users_id_seq OWNED BY public.users.id;


--
-- TOC entry 4926 (class 2604 OID 65878)
-- Name: alineaciones id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.alineaciones ALTER COLUMN id SET DEFAULT nextval('public.alineaciones_id_seq'::regclass);


--
-- TOC entry 4920 (class 2604 OID 49249)
-- Name: analisis_tacticos id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.analisis_tacticos ALTER COLUMN id SET DEFAULT nextval('public.analisis_tacticos_id_seq'::regclass);


--
-- TOC entry 4925 (class 2604 OID 49333)
-- Name: comparaciones id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.comparaciones ALTER COLUMN id SET DEFAULT nextval('public.comparaciones_id_seq'::regclass);


--
-- TOC entry 4950 (class 2604 OID 139877)
-- Name: competicion_equipo id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.competicion_equipo ALTER COLUMN id SET DEFAULT nextval('public.competicion_equipo_id_seq'::regclass);


--
-- TOC entry 4940 (class 2604 OID 123425)
-- Name: competiciones id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.competiciones ALTER COLUMN id SET DEFAULT nextval('public.competiciones_id_seq'::regclass);


--
-- TOC entry 4949 (class 2604 OID 139854)
-- Name: confederaciones id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.confederaciones ALTER COLUMN id SET DEFAULT nextval('public.confederaciones_id_seq'::regclass);


--
-- TOC entry 4947 (class 2604 OID 139823)
-- Name: divisiones id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.divisiones ALTER COLUMN id SET DEFAULT nextval('public.divisiones_id_seq'::regclass);


--
-- TOC entry 4934 (class 2604 OID 107041)
-- Name: equipos id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.equipos ALTER COLUMN id SET DEFAULT nextval('public.equipos_id_seq'::regclass);


--
-- TOC entry 4953 (class 2604 OID 180769)
-- Name: estadios id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.estadios ALTER COLUMN id SET DEFAULT nextval('public.estadios_id_seq'::regclass);


--
-- TOC entry 4933 (class 2604 OID 90463)
-- Name: estadisticas_jugador_partido id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.estadisticas_jugador_partido ALTER COLUMN id SET DEFAULT nextval('public.estadisticas_jugador_partido_id_seq'::regclass);


--
-- TOC entry 4936 (class 2604 OID 107070)
-- Name: estilos_defensivos id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.estilos_defensivos ALTER COLUMN id SET DEFAULT nextval('public.estilos_defensivos_id_seq'::regclass);


--
-- TOC entry 4935 (class 2604 OID 107061)
-- Name: estilos_ofensivos id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.estilos_ofensivos ALTER COLUMN id SET DEFAULT nextval('public.estilos_ofensivos_id_seq'::regclass);


--
-- TOC entry 4914 (class 2604 OID 49184)
-- Name: failed_jobs id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.failed_jobs ALTER COLUMN id SET DEFAULT nextval('public.failed_jobs_id_seq'::regclass);


--
-- TOC entry 4946 (class 2604 OID 139809)
-- Name: federaciones id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.federaciones ALTER COLUMN id SET DEFAULT nextval('public.federaciones_id_seq'::regclass);


--
-- TOC entry 4924 (class 2604 OID 49314)
-- Name: foro_comentarios id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.foro_comentarios ALTER COLUMN id SET DEFAULT nextval('public.foro_comentarios_id_seq'::regclass);


--
-- TOC entry 4923 (class 2604 OID 49300)
-- Name: foro_posts id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.foro_posts ALTER COLUMN id SET DEFAULT nextval('public.foro_posts_id_seq'::regclass);


--
-- TOC entry 4922 (class 2604 OID 49291)
-- Name: historial_enfrentamientos id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.historial_enfrentamientos ALTER COLUMN id SET DEFAULT nextval('public.historial_enfrentamientos_id_seq'::regclass);


--
-- TOC entry 4938 (class 2604 OID 107096)
-- Name: instrucciones_individuales id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.instrucciones_individuales ALTER COLUMN id SET DEFAULT nextval('public.instrucciones_individuales_id_seq'::regclass);


--
-- TOC entry 4939 (class 2604 OID 107115)
-- Name: instrucciones_portero id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.instrucciones_portero ALTER COLUMN id SET DEFAULT nextval('public.instrucciones_portero_id_seq'::regclass);


--
-- TOC entry 4928 (class 2604 OID 65899)
-- Name: jugadores id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.jugadores ALTER COLUMN id SET DEFAULT nextval('public.jugadores_id_seq'::regclass);


--
-- TOC entry 4911 (class 2604 OID 49159)
-- Name: migrations id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.migrations ALTER COLUMN id SET DEFAULT nextval('public.migrations_id_seq'::regclass);


--
-- TOC entry 4944 (class 2604 OID 123434)
-- Name: partidos id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.partidos ALTER COLUMN id SET DEFAULT nextval('public.partidos_id_seq'::regclass);


--
-- TOC entry 4918 (class 2604 OID 49217)
-- Name: permisos id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.permisos ALTER COLUMN id SET DEFAULT nextval('public.permisos_id_seq'::regclass);


--
-- TOC entry 4916 (class 2604 OID 49196)
-- Name: personal_access_tokens id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.personal_access_tokens ALTER COLUMN id SET DEFAULT nextval('public.personal_access_tokens_id_seq'::regclass);


--
-- TOC entry 4921 (class 2604 OID 49263)
-- Name: rivales id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.rivales ALTER COLUMN id SET DEFAULT nextval('public.rivales_id_seq'::regclass);


--
-- TOC entry 4919 (class 2604 OID 49226)
-- Name: role_permiso id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.role_permiso ALTER COLUMN id SET DEFAULT nextval('public.role_permiso_id_seq'::regclass);


--
-- TOC entry 4917 (class 2604 OID 49208)
-- Name: roles id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.roles ALTER COLUMN id SET DEFAULT nextval('public.roles_id_seq'::regclass);


--
-- TOC entry 4937 (class 2604 OID 107079)
-- Name: roles_balon_parado id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.roles_balon_parado ALTER COLUMN id SET DEFAULT nextval('public.roles_balon_parado_id_seq'::regclass);


--
-- TOC entry 4952 (class 2604 OID 164385)
-- Name: selecciones id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.selecciones ALTER COLUMN id SET DEFAULT nextval('public.selecciones_id_seq'::regclass);


--
-- TOC entry 4931 (class 2604 OID 66131)
-- Name: tactica_jugador id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.tactica_jugador ALTER COLUMN id SET DEFAULT nextval('public.tactica_jugador_id_seq'::regclass);


--
-- TOC entry 4929 (class 2604 OID 66117)
-- Name: tacticas_predefinidas id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.tacticas_predefinidas ALTER COLUMN id SET DEFAULT nextval('public.tacticas_predefinidas_id_seq'::regclass);


--
-- TOC entry 4932 (class 2604 OID 90453)
-- Name: tipos_estadisticas id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.tipos_estadisticas ALTER COLUMN id SET DEFAULT nextval('public.tipos_estadisticas_id_seq'::regclass);


--
-- TOC entry 4927 (class 2604 OID 65892)
-- Name: tipos_jugadores id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.tipos_jugadores ALTER COLUMN id SET DEFAULT nextval('public.tipos_jugadores_id_seq'::regclass);


--
-- TOC entry 4912 (class 2604 OID 49166)
-- Name: users id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users ALTER COLUMN id SET DEFAULT nextval('public.users_id_seq'::regclass);


--
-- TOC entry 5257 (class 0 OID 65875)
-- Dependencies: 245
-- Data for Name: alineaciones; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.alineaciones (id, user_id, nombre, descripcion, formacion, posiciones, created_at, updated_at) FROM stdin;
8	7	4-4-2 (4-3-1-2)	4-4-2 en rombo con un media punta y dos delanteros centros	\N	"[{\\"id\\":\\"jugador1\\",\\"x\\":\\"166.00\\",\\"y\\":\\"91.00\\"},{\\"id\\":\\"jugador2\\",\\"x\\":\\"371.00\\",\\"y\\":\\"86.00\\"},{\\"id\\":\\"jugador3\\",\\"x\\":\\"259.00\\",\\"y\\":\\"259.00\\"},{\\"id\\":\\"jugador4\\",\\"x\\":\\"159.00\\",\\"y\\":\\"380.00\\"},{\\"id\\":\\"jugador5\\",\\"x\\":\\"375.00\\",\\"y\\":\\"394.00\\"},{\\"id\\":\\"jugador6\\",\\"x\\":\\"254.00\\",\\"y\\":\\"476.00\\"},{\\"id\\":\\"jugador7\\",\\"x\\":\\"62.00\\",\\"y\\":\\"559.00\\"},{\\"id\\":\\"jugador8\\",\\"x\\":\\"196.00\\",\\"y\\":\\"605.00\\"},{\\"id\\":\\"jugador9\\",\\"x\\":\\"334.00\\",\\"y\\":\\"606.00\\"},{\\"id\\":\\"jugador10\\",\\"x\\":\\"479.00\\",\\"y\\":\\"563.00\\"},{\\"id\\":\\"jugador11\\",\\"x\\":\\"263.00\\",\\"y\\":\\"695.00\\"},{\\"id\\":\\"jugador12\\",\\"x\\":\\"0.00\\",\\"y\\":\\"0.00\\"},{\\"id\\":\\"jugador13\\",\\"x\\":\\"0.00\\",\\"y\\":\\"0.00\\"},{\\"id\\":\\"jugador14\\",\\"x\\":\\"0.00\\",\\"y\\":\\"0.00\\"},{\\"id\\":\\"jugador15\\",\\"x\\":\\"0.00\\",\\"y\\":\\"0.00\\"}]"	2025-11-12 17:07:19	2025-11-12 17:07:19
10	7	4-3-3	4-3-3 con un mediocampo defensivo y doble interior	\N	"[{\\"id\\":\\"jugador1\\",\\"x\\":256,\\"y\\":77,\\"tipo_jugador_id\\":\\"2\\"},{\\"id\\":\\"jugador2\\",\\"x\\":461,\\"y\\":155,\\"tipo_jugador_id\\":\\"4\\"},{\\"id\\":\\"jugador3\\",\\"x\\":50,\\"y\\":153,\\"tipo_jugador_id\\":\\"7\\"},{\\"id\\":\\"jugador4\\",\\"x\\":396,\\"y\\":312,\\"tipo_jugador_id\\":\\"10\\"},{\\"id\\":\\"jugador5\\",\\"x\\":142,\\"y\\":316,\\"tipo_jugador_id\\":\\"11\\"},{\\"id\\":\\"jugador6\\",\\"x\\":267,\\"y\\":398,\\"tipo_jugador_id\\":\\"8\\"},{\\"id\\":\\"jugador7\\",\\"x\\":53,\\"y\\":515,\\"tipo_jugador_id\\":\\"5\\"},{\\"id\\":\\"jugador8\\",\\"x\\":183,\\"y\\":595,\\"tipo_jugador_id\\":\\"3\\"},{\\"id\\":\\"jugador9\\",\\"x\\":365,\\"y\\":590,\\"tipo_jugador_id\\":\\"3\\"},{\\"id\\":\\"jugador10\\",\\"x\\":499,\\"y\\":516,\\"tipo_jugador_id\\":\\"6\\"},{\\"id\\":\\"jugador11\\",\\"x\\":267,\\"y\\":713,\\"tipo_jugador_id\\":\\"12\\"}]"	2025-11-12 17:46:25	2025-11-12 22:09:19
11	7	3-5-2	3-5-2 con dos carrileros y doble delantero centro	\N	"[{\\"id\\":\\"jugador1\\",\\"x\\":210.96434550585,\\"y\\":157.96434550585,\\"tipo_jugador_id\\":\\"2\\"},{\\"id\\":\\"jugador2\\",\\"x\\":357,\\"y\\":159,\\"tipo_jugador_id\\":\\"2\\"},{\\"id\\":\\"jugador3\\",\\"x\\":259,\\"y\\":389,\\"tipo_jugador_id\\":\\"8\\"},{\\"id\\":\\"jugador4\\",\\"x\\":364,\\"y\\":340,\\"tipo_jugador_id\\":\\"10\\"},{\\"id\\":\\"jugador5\\",\\"x\\":151,\\"y\\":340,\\"tipo_jugador_id\\":\\"11\\"},{\\"id\\":\\"jugador6\\",\\"x\\":22.5999755859375,\\"y\\":310.20001220703125,\\"tipo_jugador_id\\":\\"5\\"},{\\"id\\":\\"jugador7\\",\\"x\\":497,\\"y\\":303,\\"tipo_jugador_id\\":\\"6\\"},{\\"id\\":\\"jugador8\\",\\"x\\":259,\\"y\\":706,\\"tipo_jugador_id\\":\\"12\\"},{\\"id\\":\\"jugador9\\",\\"x\\":159,\\"y\\":584,\\"tipo_jugador_id\\":\\"3\\"},{\\"id\\":\\"jugador10\\",\\"x\\":259,\\"y\\":586,\\"tipo_jugador_id\\":\\"3\\"},{\\"id\\":\\"jugador11\\",\\"x\\":369,\\"y\\":585,\\"tipo_jugador_id\\":\\"3\\"}]"	2025-11-12 21:56:14	2025-11-12 22:50:03
9	7	4-3-3 (4-2-1-3)	4-3-3 con doble mediocampo defensivo y un media punta	\N	"[{\\"id\\":\\"jugador1\\",\\"x\\":63,\\"y\\":151,\\"tipo_jugador_id\\":\\"7\\"},{\\"id\\":\\"jugador2\\",\\"x\\":254,\\"y\\":68,\\"tipo_jugador_id\\":\\"2\\"},{\\"id\\":\\"jugador3\\",\\"x\\":455,\\"y\\":152,\\"tipo_jugador_id\\":\\"4\\"},{\\"id\\":\\"jugador4\\",\\"x\\":359,\\"y\\":351,\\"tipo_jugador_id\\":\\"8\\"},{\\"id\\":\\"jugador5\\",\\"x\\":175,\\"y\\":350,\\"tipo_jugador_id\\":\\"8\\"},{\\"id\\":\\"jugador6\\",\\"x\\":256,\\"y\\":272,\\"tipo_jugador_id\\":\\"9\\"},{\\"id\\":\\"jugador7\\",\\"x\\":36,\\"y\\":477,\\"tipo_jugador_id\\":\\"5\\"},{\\"id\\":\\"jugador8\\",\\"x\\":161.30284920801932,\\"y\\":560.9695158746861,\\"tipo_jugador_id\\":\\"3\\"},{\\"id\\":\\"jugador9\\",\\"x\\":358,\\"y\\":552,\\"tipo_jugador_id\\":\\"3\\"},{\\"id\\":\\"jugador10\\",\\"x\\":493,\\"y\\":474,\\"tipo_jugador_id\\":\\"6\\"},{\\"id\\":\\"jugador11\\",\\"x\\":244,\\"y\\":663.0000610351562,\\"tipo_jugador_id\\":\\"12\\"}]"	2025-11-12 17:44:01	2026-05-21 18:21:21
\.


--
-- TOC entry 5245 (class 0 OID 49246)
-- Dependencies: 233
-- Data for Name: analisis_tacticos; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.analisis_tacticos (id, user_id, equipo_propietario, descripcion, recomendaciones, fecha, created_at, updated_at) FROM stdin;
\.


--
-- TOC entry 5255 (class 0 OID 49330)
-- Dependencies: 243
-- Data for Name: comparaciones; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.comparaciones (id, equipo_a, equipo_b, estadisticas, fecha, created_at, updated_at) FROM stdin;
\.


--
-- TOC entry 5293 (class 0 OID 139874)
-- Dependencies: 281
-- Data for Name: competicion_equipo; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.competicion_equipo (id, competicion_id, equipo_id, estado, created_at, updated_at) FROM stdin;
2	10	17	inscrito	2025-11-27 12:05:23	2025-11-27 12:05:23
3	10	3	inscrito	2025-11-27 12:05:28	2025-11-27 12:05:28
4	10	5	inscrito	2025-11-27 12:05:30	2025-11-27 12:05:30
5	10	18	inscrito	2025-11-27 12:05:33	2025-11-27 12:05:33
7	6	22	inscrito	2025-12-12 15:48:44	2025-12-12 15:48:44
8	6	28	inscrito	2025-12-12 15:48:56	2025-12-12 15:48:56
9	6	19	inscrito	2025-12-12 15:49:02	2025-12-12 15:49:02
10	6	27	inscrito	2025-12-12 15:49:05	2025-12-12 15:49:05
12	6	33	inscrito	2025-12-12 15:49:08	2025-12-12 15:49:08
13	6	31	inscrito	2025-12-12 15:49:10	2025-12-12 15:49:10
14	6	17	inscrito	2025-12-12 15:49:12	2025-12-12 15:49:12
15	6	3	inscrito	2025-12-12 15:49:15	2025-12-12 15:49:15
16	6	32	inscrito	2025-12-12 15:49:17	2025-12-12 15:49:17
17	6	24	inscrito	2025-12-12 15:49:20	2025-12-12 15:49:20
18	6	30	inscrito	2025-12-12 15:49:22	2025-12-12 15:49:22
19	6	36	inscrito	2025-12-12 15:49:24	2025-12-12 15:49:24
20	6	5	inscrito	2025-12-12 15:49:26	2025-12-12 15:49:26
21	6	29	inscrito	2025-12-12 15:49:29	2025-12-12 15:49:29
22	6	35	inscrito	2025-12-12 15:49:31	2025-12-12 15:49:31
23	6	25	inscrito	2025-12-12 15:49:33	2025-12-12 15:49:33
24	6	26	inscrito	2025-12-12 15:49:35	2025-12-12 15:49:35
25	6	23	inscrito	2025-12-12 15:49:37	2025-12-12 15:49:37
26	6	18	inscrito	2025-12-12 15:49:39	2025-12-12 15:49:39
27	10	19	inscrito	2025-12-12 15:50:04	2025-12-12 15:50:04
28	10	25	inscrito	2025-12-12 15:50:07	2025-12-12 15:50:07
29	10	27	inscrito	2025-12-12 15:50:11	2025-12-12 15:50:11
30	10	30	inscrito	2025-12-12 15:50:14	2025-12-12 15:50:14
31	10	23	inscrito	2025-12-12 15:50:16	2025-12-12 15:50:16
32	10	26	inscrito	2025-12-12 15:50:18	2025-12-12 15:50:18
33	10	32	inscrito	2025-12-12 15:50:21	2025-12-12 15:50:21
34	10	24	inscrito	2025-12-12 15:50:23	2025-12-12 15:50:23
35	10	29	inscrito	2025-12-12 15:50:25	2025-12-12 15:50:25
36	10	31	inscrito	2025-12-12 15:50:28	2025-12-12 15:50:28
37	10	36	inscrito	2025-12-12 15:50:31	2025-12-12 15:50:31
38	10	28	inscrito	2025-12-12 15:50:36	2025-12-12 15:50:36
40	10	33	inscrito	2025-12-12 15:50:40	2025-12-12 15:50:40
41	10	22	inscrito	2025-12-12 15:50:42	2025-12-12 15:50:42
42	10	35	inscrito	2025-12-12 15:50:44	2025-12-12 15:50:44
43	14	22	inscrito	2025-12-12 15:52:47	2025-12-12 15:52:47
44	14	5	inscrito	2025-12-12 15:52:55	2025-12-12 15:52:55
45	14	3	inscrito	2025-12-12 15:52:59	2025-12-12 15:52:59
46	14	19	inscrito	2025-12-12 15:53:02	2025-12-12 15:53:02
\.


--
-- TOC entry 5283 (class 0 OID 123422)
-- Dependencies: 271
-- Data for Name: competiciones; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.competiciones (id, nombre, temporada, created_at, updated_at, imagen, federacion_id, division_id, confederacion_id, formato, formato_extra, nivel_minimo, nivel_maximo, es_oficial, es_internacional) FROM stdin;
6	LALIGA EA	24/25	2025-11-20 14:12:57	2025-12-12 15:51:26	competiciones/YHIrwMQLkO27g73rDL8CTjOCHXY3m8ill33Y9NS2.png	1	1	1	liga	\N	1	1	t	f
10	Copa del Rey	24/25	2025-11-27 05:46:35	2025-12-12 15:51:38	competiciones/VFwtB4CCfos5HgVv8FzSzs1a8tFUrOgJ2oLlW8oK.png	1	1	1	copa	\N	1	3	t	f
14	Supercopa de España	24/25	2025-12-12 15:48:28	2025-12-12 15:51:48	competiciones/h9HqzzWgJoMh45WVqu1Kc3KG8UpbS5ADeNavXk3u.png	1	1	1	copa	\N	1	1	t	f
\.


--
-- TOC entry 5291 (class 0 OID 139851)
-- Dependencies: 279
-- Data for Name: confederaciones; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.confederaciones (id, nombre, codigo, region, logo, created_at, updated_at) FROM stdin;
1	Unión de Asociaciones Europeas de Fútbol	UEFA	Europa	confederaciones/tLv3rYtNUhp0JfBkB7j0eyylpjtBrqb28TaveitT.png	2025-11-27 09:35:08	2025-11-27 09:35:08
4	Confederación Sudamericana de Fútbol	CONMEBOL	Sudamérica	confederaciones/6xA3ascJbu6ezHz0dOnK6ojaNyG06Tytka0IE95q.png	2025-11-27 10:14:27	2025-11-27 10:14:27
5	Confederación Africana de Fútbol	CAF	Africa	confederaciones/MCjbuhyijVq0FgaAa17OjgJIza5DEOcHS78WYePg.png	2025-12-13 05:14:05	2025-12-13 05:14:05
6	Confederación Asiática de Fútbol	AFC	Asia	confederaciones/JMt6o82NzcgudSzWHvqqVmhy2lKf7j7QQpE31AqZ.png	2025-12-13 05:15:59	2025-12-13 05:15:59
7	Confederación de Fútbol Asociación de Norte, Centroamérica y el Caribe	CONCACAF	Centroamerica	confederaciones/GSCCeyH7bzQpfEjJ4ySpKDVbMzDCu5rpr8Gjy70c.png	2025-12-13 05:17:59	2025-12-13 05:17:59
8	Confederación de Fútbol de Oceanía	OFC	Oceanía	confederaciones/JhfjArlfKmr0CsMWKpJxkUY7sUVTf8XYE0q9AckB.png	2025-12-13 05:23:54	2025-12-13 05:23:54
\.


--
-- TOC entry 5289 (class 0 OID 139820)
-- Dependencies: 277
-- Data for Name: divisiones; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.divisiones (id, federacion_id, nombre, categoria, created_at, updated_at, nivel) FROM stdin;
1	1	Primera división Española	Profesional	2025-11-27 07:19:46	2025-11-27 07:19:46	1
3	4	Primera división Inglesa	Profesional	2025-11-27 07:43:21	2025-11-27 07:43:21	1
2	1	Segunda división Española	Profesional	2025-11-27 07:38:46	2025-11-27 08:30:18	2
\.


--
-- TOC entry 5271 (class 0 OID 107038)
-- Dependencies: 259
-- Data for Name: equipos; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.equipos (id, nombre, ciudad, entrenador, logo, created_at, updated_at, federacion_id, division_id, user_id, tacticas_ia_id) FROM stdin;
28	CA Osasuna	Pamplona	Jagoba Arrasate	logos/1DMx8naPSrv6uz7o4dQN1c7dgw3pqzs7aF5ANSBB.png	2025-12-04 10:06:57	2025-12-04 14:13:47	1	1	\N	\N
29	RCD Mallorca	Palma de Mallorca	Javier Aguirre	logos/eQ0s1SVLOwn3exzGhWMcYoSBgUsR3aERTZAMq1fy.png	2025-12-04 10:06:57	2025-12-04 14:14:32	1	1	\N	\N
30	RCD Espanyol	Barcelona	Manolo González	logos/Z25RhUr2lxqlAUtiLfHzce3So23BaFC0s9HjmcfJ.png	2025-12-04 10:06:57	2025-12-04 14:15:08	1	1	\N	\N
31	Real Sociedad	San Sebastián	Imanol Alguacil	logos/mWDk3mkJRHD6fSJMsPeUTACmgmkm2dSSWlSHWym8.png	2025-12-04 10:06:57	2025-12-04 14:15:35	1	1	\N	\N
32	Rayo Vallecano	Madrid	Íñigo Pérez	logos/XC9vnsPe0x50riDPj3jOqukL5M6K6ISpSEQyRcra.webp	2025-12-04 10:06:57	2025-12-04 14:16:40	1	1	\N	\N
33	Sevilla FC	Sevilla	Quique Sánchez Flores	logos/ONj5vsVYrSQ4LUsfbc1RVATsBlmXgxXoXax1u3mm.png	2025-12-04 10:06:57	2025-12-04 14:20:31	1	1	\N	\N
35	Valencia CF	Valencia	Rubén Baraja	logos/AODoIHbisCNCCYZdIv6jDI4wmT0WGlSoVuF21cBW.png	2025-12-04 10:06:57	2025-12-04 14:21:39	1	1	\N	\N
48	Independiente Petrolero	Sucre		\N	2026-05-19 15:26:10	2026-05-19 15:26:10	\N	\N	\N	322
36	Real Valladolid CF	Valladolid	Paulo Pezzolano	logos/jK22ohZBr26kaiKLOD8GqG5Cn1HCK5xtrbLM2fZj.png	2025-12-04 10:06:57	2025-12-04 14:22:55	1	1	\N	\N
17	Real Betis	Sevilla	Manuel Pellegrini	logos/9Y1zA0MwidDmxv40tB19dqqdPLCTrW8lj8PiPlmH.png	2025-11-27 06:40:24	2025-12-04 14:07:51	1	1	\N	\N
18	Villarreal CF	Villareal	Marcelino García	logos/1GgFQD9WkKalgUsMH7jozlW1uPfpViu5tWOdKsMz.png	2025-11-27 07:22:31	2025-12-04 14:08:22	1	1	\N	\N
19	Atlético de Madrid	Madrid	Diego Simeona	logos/jf4SVdM3J3p54wdMuM9QcPpu4yhRaV9QveEPzFpC.png	2025-11-27 07:53:16	2025-12-04 14:09:07	1	1	\N	\N
5	Real Madrid CF	Madrid	Xabi Alonso	logos/NFCVmDUl1TMEptp4564fh3M6ThVxHucyFGEl0Y2u.png	2025-11-12 21:08:21	2025-12-04 14:09:27	1	1	\N	\N
49	Real Tomayapo	Tarija		\N	2026-05-19 15:26:10	2026-05-19 15:26:10	\N	\N	\N	323
22	Athletic Club	Bilbao	Ernesto Valverde	logos/oIxxgnomee2dcokp44M6cUzXDA3n1sSQwMw0YVN5.png	2025-12-04 10:06:57	2025-12-04 14:10:13	1	1	\N	\N
23	Deportivo Alavés	Vitoria-Gasteiz	Luis García Plaza	logos/DadW20JxVDLFDoOGez6kw1CYcBOg5hCgqCaQSQWy.png	2025-12-04 10:06:57	2025-12-04 14:10:38	1	1	\N	\N
24	RC Celta de Vigo	Vigo	Claudio Giráldez	logos/OU4YF01zqlVn9xk4AZPr7qg9iBxmoxZJwtsrlRi5.png	2025-12-04 10:06:57	2025-12-04 14:11:31	1	1	\N	\N
25	Getafe CF	Getafe	José Bordalás	logos/oUrATUWZ2kv3FDBVIhzV8lxJm3KJ5wwv3f18kfa9.png	2025-12-04 10:06:57	2025-12-04 14:12:18	1	1	\N	\N
26	Girona FC	Girona	Míchel Sánchez	logos/t933bFq3CflQX4w3kKcC2lbsjmh3LWHDJFqITOgA.png	2025-12-04 10:06:57	2025-12-04 14:12:56	1	1	\N	\N
27	CD Leganés	Leganés	Borja Jiménez	logos/kfPiVL3YCjCgeKSLu8D1kH3KyW7tykDmkcCUwdq2.png	2025-12-04 10:06:57	2025-12-04 14:13:23	1	1	\N	\N
3	FC Barcelona	Barcelona	Hansi Flick	logos/EIlwlRqQt9h7d1HIyPhTlrGOODSX7uQZewEpDZP1.png	2025-11-12 20:50:19	2025-12-14 15:28:33	1	1	13	\N
37	Bolívar	La Paz		\N	2026-05-19 15:26:10	2026-05-19 15:26:10	\N	\N	\N	314
38	The Strongest	La Paz		\N	2026-05-19 15:26:10	2026-05-19 15:26:10	\N	\N	\N	320
39	Always Ready	La Paz		\N	2026-05-19 15:26:10	2026-05-19 15:26:10	\N	\N	\N	312
40	Blooming	Santa Cruz		\N	2026-05-19 15:26:10	2026-05-19 15:26:10	\N	\N	\N	313
41	Oriente Petrolero	Santa Cruz		\N	2026-05-19 15:26:10	2026-05-19 15:26:10	\N	\N	\N	318
42	Aurora	Cochabamba		\N	2026-05-19 15:26:10	2026-05-19 15:26:10	\N	\N	\N	311
43	Jorge Wilstermann	Cochabamba		\N	2026-05-19 15:26:10	2026-05-19 15:26:10	\N	\N	\N	316
44	Nacional Potosí	Potosí		\N	2026-05-19 15:26:10	2026-05-19 15:26:10	\N	\N	\N	317
45	Royal Pari	Santa Cruz		\N	2026-05-19 15:26:10	2026-05-19 15:26:10	\N	\N	\N	319
46	Guabirá	Santa Cruz		\N	2026-05-19 15:26:10	2026-05-19 15:26:10	\N	\N	\N	315
47	Santa Cruz FC	Santa Cruz		\N	2026-05-19 15:26:10	2026-05-19 15:26:10	\N	\N	\N	321
50	San Antonio Bulo Bulo	Cochabamba		\N	2026-05-19 15:26:10	2026-05-19 15:26:10	\N	\N	\N	324
51	Universitario de Vinto	Cochabamba		\N	2026-05-19 15:26:10	2026-05-19 15:26:10	\N	\N	\N	325
52	Real Oruro	Oruro		\N	2026-05-19 15:26:10	2026-05-19 15:26:10	\N	\N	\N	326
53	Gualberto Villarroel SJ	Cochabamba		\N	2026-05-19 15:26:10	2026-05-19 15:26:10	\N	\N	\N	327
\.


--
-- TOC entry 5297 (class 0 OID 180766)
-- Dependencies: 285
-- Data for Name: estadios; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.estadios (id, nombre, ciudad, pais, imagen, equipo_id, created_at, updated_at) FROM stdin;
2	Spotify Camp Nou	Barcelona	España	estadios/hvxNXNASLIyTydf8MNOSYMe3B1m3PPguBvgjV1Pg.jpg	3	2025-12-11 02:19:35	2025-12-11 02:20:59
3	Bernabéu	Madrid	España	estadios/zF9FO56zDb3sLaoNQNFXxKFfcw0yYVfetvkSCMcb.jpg	5	2025-12-12 19:26:58	2025-12-12 19:26:58
4	El Sadar	Pamplona	España	estadios/vIsgYZtbxwZxnd8ryUqTBDowLsr32oZraWAAsePQ.jpg	28	2025-12-12 19:44:43	2025-12-12 19:44:43
5	Son Moix	Mallorca	España	estadios/VQtHPpkDijfqlswBvDKSnBJEeTcAyWbjitUaWGJE.jpg	29	2025-12-12 19:49:56	2025-12-12 19:49:56
6	RCDE Stadium	Barcelona	España	estadios/TUL3YRvTu6UrGThH9g2BytKKjIPFWMDablIoJSt4.jpg	30	2025-12-12 19:51:01	2025-12-12 19:51:01
8	Vallecas	Madrid	España	estadios/evzQbsfN8gzejvgbbRR3ZFTCfWYL3eQUOFCAZM4E.jpg	32	2025-12-12 19:57:24	2025-12-12 19:57:24
9	Ramón Sánchez-Pizjuán	Sevilla	España	estadios/UHlqlz51AisbUL5rGgt1XoHyjZZjAEnSbA9jlPY3.jpg	33	2025-12-12 19:59:09	2025-12-12 19:59:09
11	Mestalla	Valencia	España	estadios/GaS2fObeOAxVkzKP7ri50QmmYOMuPzIgKAskjtsb.jpg	35	2025-12-12 20:02:39	2025-12-12 20:02:39
12	José Zorrilla	Valladolid	España	estadios/rp4yVb56I98JGMOhdLl7XslXlsJfirl0Ee6BOwRP.jpg	36	2025-12-12 20:04:11	2025-12-12 20:04:11
14	La Cerámica	Villareal	España	estadios/MpbC3LKBbcLKX8HdJOSyGJhGj1YaojludCVIXYxK.jpg	18	2025-12-12 20:10:01	2025-12-12 20:10:01
15	Riyadh Air Metropolitano	Madrid	España	estadios/Z2fG4Y1VSlQHKnrvt6evxm2K7wqopXRjsnsrVSYr.jpg	19	2025-12-12 20:10:54	2025-12-12 20:10:54
16	San Mamés	Bilbao	España	estadios/V6qN2UhGG9FpRPelWcX3am6GCaKBfjVkHJl66y6G.jpg	22	2025-12-12 20:11:58	2025-12-12 20:11:58
17	Mendizorroza	Vitoria-Gasteiz	España	estadios/Rlr88ULUy75jSUgtna0BNxIdBp1C9NGnMSVMglR0.jpg	23	2025-12-12 20:13:32	2025-12-12 20:13:32
18	Abanca Balaídos	Vigo	España	estadios/4R7BFOPvyWpA6YYpPNRDxZXC35X5BZ5syLNEu6XP.jpg	24	2025-12-12 20:15:21	2025-12-12 20:15:30
19	Coliseum	Madrid	España	estadios/ga9qBeE1GKNVhISD8ff1C0SSRGQ2Y5aemiodt91b.jpg	25	2025-12-12 20:16:30	2025-12-12 20:16:30
20	Montilivi	Girona	España	estadios/6e5gsI3m6PCCiojVo2iMTq92wrluEKfOdNvgQLIA.jpg	26	2025-12-12 20:17:49	2025-12-12 20:17:49
21	Ontime Butarque	Madrid	España	estadios/zNlloGaFWsH88f5bxsyny2TTsw6cdA1Ja2YDMnhj.jpg	27	2025-12-12 20:18:54	2025-12-12 20:18:54
13	Benito Villamarín	Sevilla	España	estadios/YHUVE9owVsGf7CZHUHTT1NqqIEEMiBV5XAYat48W.jpg	17	2025-12-12 20:06:39	2025-12-12 20:19:58
7	Anoeta	San Sebastián	España	estadios/oYKSf9X0QJY3ubzoeoJZgHqhwPuNourQQguSvN6h.jpg	31	2025-12-12 19:54:49	2025-12-12 20:20:31
10	Gran Canaria	Las Palmas	España	estadios/8Rg9Ola81GBHsDhpfVLGQGEaF6sRLq8ZH7MwAD8h.jpg	\N	2025-12-12 20:01:13	2025-12-12 20:01:13
\.


--
-- TOC entry 5269 (class 0 OID 90460)
-- Dependencies: 257
-- Data for Name: estadisticas_jugador_partido; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.estadisticas_jugador_partido (id, jugador_id, tipo_estadistica_id, valor, created_at, updated_at, partido_id) FROM stdin;
\.


--
-- TOC entry 5275 (class 0 OID 107067)
-- Dependencies: 263
-- Data for Name: estilos_defensivos; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.estilos_defensivos (id, nombre, descripcion, created_at, updated_at) FROM stdin;
1	Presión alta	Presionar al rival hasta recuperar el balón	2025-11-13 06:56:39	2025-11-13 14:03:46
4	Marcaje en zona	Cada jugador esta encargado de una área especifica del campo de juego	2025-12-04 21:43:54	2025-12-04 21:43:54
\.


--
-- TOC entry 5273 (class 0 OID 107058)
-- Dependencies: 261
-- Data for Name: estilos_ofensivos; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.estilos_ofensivos (id, nombre, descripcion, created_at, updated_at) FROM stdin;
2	Posesión	pases rápidos y llegar con calma al área rival	2025-11-13 06:54:02	2025-11-20 13:55:59
3	Contraataque	Esperar al equipo rival en área propia para que cometa el error y llegar rápido al área rival	2025-12-04 21:35:45	2025-12-04 21:35:45
4	Balones Largos	Tirar balones largos, para llegar rápido al área rival	2025-12-04 21:40:36	2025-12-04 21:40:36
\.


--
-- TOC entry 5235 (class 0 OID 49181)
-- Dependencies: 223
-- Data for Name: failed_jobs; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.failed_jobs (id, uuid, connection, queue, payload, exception, failed_at) FROM stdin;
\.


--
-- TOC entry 5287 (class 0 OID 139806)
-- Dependencies: 275
-- Data for Name: federaciones; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.federaciones (id, nombre, pais, sigla, logo, created_at, updated_at, divisiones, confederacion_id) FROM stdin;
1	Real Federación Española de Fútbol	España	RFEF	federaciones/POWepLQLW7SGk7G2RT7X3jVlWvLg1Kgf6o0AvNMW.png	2025-11-27 06:25:20	2025-11-27 10:12:44	\N	1
4	The Football Association	Inglaterra	FA	federaciones/MHRNul9jRZPYu3SvssfQxaiwN5R8BQy9Zr2YxfVz.png	2025-11-27 07:42:27	2025-11-27 10:12:52	\N	1
6	Asociación del Fútbol Argentino	Argentina	AFA	federaciones/5p3pD7qyhluQ7Yj9IF1gxHkncGICyOJq8mHieCUq.png	2025-11-27 10:19:39	2025-11-27 10:19:44	\N	4
\.


--
-- TOC entry 5253 (class 0 OID 49311)
-- Dependencies: 241
-- Data for Name: foro_comentarios; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.foro_comentarios (id, post_id, user_id, contenido, created_at, updated_at) FROM stdin;
\.


--
-- TOC entry 5251 (class 0 OID 49297)
-- Dependencies: 239
-- Data for Name: foro_posts; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.foro_posts (id, user_id, titulo, contenido, created_at, updated_at) FROM stdin;
\.


--
-- TOC entry 5249 (class 0 OID 49288)
-- Dependencies: 237
-- Data for Name: historial_enfrentamientos; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.historial_enfrentamientos (id, equipo_local, equipo_visitante, fecha, resultado, notas, created_at, updated_at) FROM stdin;
\.


--
-- TOC entry 5279 (class 0 OID 107093)
-- Dependencies: 267
-- Data for Name: instrucciones_individuales; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.instrucciones_individuales (id, tactica_predefinida_id, jugador_id, instruccion, created_at, updated_at) FROM stdin;
\.


--
-- TOC entry 5281 (class 0 OID 107112)
-- Dependencies: 269
-- Data for Name: instrucciones_portero; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.instrucciones_portero (id, tactica_predefinida_id, tipo_instruccion, valor, created_at, updated_at) FROM stdin;
\.


--
-- TOC entry 5261 (class 0 OID 65896)
-- Dependencies: 249
-- Data for Name: jugadores; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.jugadores (id, nombre, apellido, tipo_jugador_id, habilidades, created_at, updated_at, equipo_id, nacionalidad, seleccion_id, foto) FROM stdin;
107	Iñaki	Peña	12	\N	2025-12-13 04:53:00	2025-12-13 04:53:00	3	Española	2	jugadores/RPg3mFRVUS425bJyd1iHqTuzR8uWg7pKWa9GVL7n.png
109	Pablo	Torre	9	\N	2025-12-13 04:56:49	2025-12-13 04:56:49	3	Española	2	jugadores/C5gfpHH9fD7K7zVXKacseZxUtYJPQVwiRwNfSRDu.png
111	Pau	Víctor	2	\N	2025-12-13 04:59:28	2025-12-13 04:59:28	3	Española	2	jugadores/HUVHldrjV3VolMYAkwrx9SDHlcxjRQp7v6WiW6j6.png
5	Jules	Kounde	6	{"pase":"8","remate":"5","regate":"5","defensa":"9","velocidad":"8","resistencia":"10","mentalidad":"8"}	2025-10-21 04:54:06	2025-12-04 15:52:51	3	Francesa	11	jugadores/IJPMiDZGXhSVKDuOtsuh31l6p03A7r6QWVlzEH6P.png
6	Alejandro	Balde	5	{"pase":"8","remate":"4","regate":"6","defensa":"6","velocidad":"10","resistencia":"9","mentalidad":"7"}	2025-10-21 04:54:45	2025-12-04 15:53:21	3	Española	2	jugadores/W1s6Lv1doaOjlcQOO7yICCewNe5SdHuUPzg9ImKE.png
7	Frenkie	De Jong	8	{"pase":"9","remate":"6","regate":"6","defensa":"8","velocidad":"8","resistencia":"9","mentalidad":"9"}	2025-10-21 04:56:05	2025-12-04 15:53:49	3	Nerlandesa	4	jugadores/gopcwwlKABvx2GOojCleKInZeONnuN5JzMHIWfy3.png
8	Pedri	Gonzales	8	{"pase":"10","remate":"7","regate":"9","defensa":"7","velocidad":"8","resistencia":"8","mentalidad":"8"}	2025-10-21 04:56:48	2025-12-04 15:54:14	3	Española	2	jugadores/7MkYBZ2vCGWhK37peiRq3LIcpsMSkyaDfpHtVcp0.png
113	Aitor	Fernandez	12	\N	2025-12-13 10:34:35	2025-12-13 10:34:35	28	española	2	jugadores/fotos/Aitor.jpg
114	Dimitrios	Stamatakis	12	\N	2025-12-13 10:34:35	2025-12-13 10:34:35	28	griega	84	jugadores/fotos/Dimitrios.jpg
115	Pablo	Valencia	12	\N	2025-12-13 10:34:35	2025-12-13 10:34:35	28	estadounidense	217	jugadores/fotos/Pablo.jpg
116	Sergio	Herrera	12	\N	2025-12-13 10:34:35	2025-12-13 10:34:35	28	española	2	jugadores/fotos/Sergio.jpg
117	Abel	Bretones	5	\N	2025-12-13 10:34:35	2025-12-13 10:34:35	28	española	2	jugadores/fotos/Abel.jpg
118	Alejandro	Catena	3	\N	2025-12-13 10:34:35	2025-12-13 10:34:35	28	española	2	jugadores/fotos/Catena.jpg
119	Diego	Espejo	3	\N	2025-12-13 10:34:35	2025-12-13 10:34:35	28	española	2	jugadores/fotos/Diego.jpg
120	Enzo	Boyomo	3	\N	2025-12-13 10:34:35	2025-12-13 10:34:35	28	francesa	11	jugadores/fotos/Enzo.jpg
121	Ismael	Sierra	6	\N	2025-12-13 10:34:35	2025-12-13 10:34:35	28	española	2	jugadores/fotos/Ismael.jpg
122	Iñigo	Arguibide	6	\N	2025-12-13 10:34:35	2025-12-13 10:34:35	28	española	2	jugadores/fotos/Iñigo.jpg
123	Jesús	Areso	6	\N	2025-12-13 10:34:35	2025-12-13 10:34:35	28	estadounidense	217	jugadores/fotos/Jesús.jpg
124	Jorge	Herrando	3	\N	2025-12-13 10:34:35	2025-12-13 10:34:35	28	española	2	jugadores/fotos/Jorge.jpg
9	Fermin	Lopez	9	{"pase":"7","remate":"7","regate":"8","defensa":"6","velocidad":"8","resistencia":"8","mentalidad":"8"}	2025-10-21 04:57:32	2025-12-04 15:54:35	3	Española	2	jugadores/Hi9rcUZBrW6h9wgg2PNpKpZHHk4pUF0hLHVcLkqg.png
10	Lamine	Yamal	4	{"pase":"9","remate":"8","regate":"10","defensa":"6","velocidad":"8","resistencia":"8","mentalidad":"8"}	2025-10-21 04:58:06	2025-12-04 15:54:55	3	Española	2	jugadores/LmwVILCd2MvqxJhbO9c3TfshYXMfaixa8mJT9e8i.png
1	Robert	Lewandowski	2	{"pase":"8","remate":"10","regate":"3","defensa":"2","velocidad":"5","resistencia":"7","mentalidad":"8"}	2025-10-20 04:35:23	2025-12-04 15:46:37	3	Polaca	10	jugadores/psRkDxTRUrjxb2NLBHtGUAkcbUzq5LAacyhEZhIB.png
14	Marc-André	Ter Stegen	12	\N	2025-11-12 23:51:50	2025-12-04 15:48:25	3	Alemana	6	jugadores/hTnM6oK5ufzISRadqMiiR19XLmZ2yIGSBss8CAMA.png
2	Pau	Cubarsi	3	{"pase":"8","remate":"3","regate":"2","defensa":"9","velocidad":"7","resistencia":"8","mentalidad":"9"}	2025-10-21 04:39:43	2025-12-04 15:49:24	3	Española	2	jugadores/HRtj0mAzY1bVPeFjV9AmemBginznOWS0R7aYWi0A.png
4	Eric	Garcia	3	{"pase":"8","remate":"7","regate":"3","defensa":"8","velocidad":"7","resistencia":"8","mentalidad":"9"}	2025-10-21 04:53:11	2025-12-04 15:50:34	3	Española	2	jugadores/80BSIEZDbjdK378LmxKB6Px8ZxJeJxZS9Pyf8S92.png
11	Raphinha	Belloli	7	{"pase":"7","remate":"8","regate":"7","defensa":"7","velocidad":"9","resistencia":"9","mentalidad":"9"}	2025-10-21 04:59:48	2025-12-04 15:55:28	3	Brasileña	5	jugadores/5iZgpmADOTkbUMhVrctZDN763lCCiyFJfD2tXUAe.png
12	Gerard	Martin	5	\N	2025-11-12 21:40:01	2025-12-04 15:55:58	3	Española	2	jugadores/ch4mLw5yvnWRv92apJlnhOxX6oUDkpzzGNB4BsAx.png
15	Wojciech	Szczesny	12	\N	2025-11-12 23:52:31	2025-12-04 15:56:21	3	Polaca	10	jugadores/7vtRnd59wBHmlCLlV1G3eIQWPHaNWk7J5tHubTnx.png
16	Ronal	Araujo	3	\N	2025-11-12 23:52:57	2025-12-04 15:56:53	3	Uruguaya	7	jugadores/J0KxgpzYC5FScbbvRPDQUrjl5aSyYsJTNqLjQDtA.png
17	Andreas	Christensen	3	\N	2025-11-12 23:53:24	2025-12-04 15:57:17	3	Danes	8	jugadores/uHCkLHGltpYMqtSYcJa8q46IdzqUi8IGhQkquXrV.png
18	Pablo	Gavi	11	\N	2025-11-12 23:53:57	2025-12-04 15:57:38	3	Española	2	jugadores/UhwlfoeWYTeyvApA6JmzsSZL8ZWMiODAKWsE2YxG.png
19	Marc	Casadó	8	\N	2025-11-12 23:54:25	2025-12-04 15:58:01	3	Española	2	jugadores/1UH1ECGGR7u3gB6li1OcZ0FBy8MtTUtpF67TEUlm.png
20	Marc	Bernal	8	\N	2025-11-12 23:54:40	2025-12-04 15:58:41	3	Española	2	jugadores/9MMd5by3dTcAI5vL4Jf7UwDLrdxvcfMdWtLSXIQC.png
21	Ferran	Torres	2	\N	2025-11-12 23:54:56	2025-12-04 15:59:13	3	Española	2	jugadores/AkXVajK0qhyEanxvlewnimImG4pil9kucaOW0acK.png
86	Antonio	Raíllo	3	\N	2025-12-11 21:59:37	2025-12-11 21:59:37	29	Español	2	jugadores/fotos/86_1765490377_Antonio.jpg
93	Samú	Costa	8	\N	2025-12-11 21:59:37	2025-12-11 21:59:37	29	Frances	11	jugadores/fotos/Samú.jpg
87	David	López	3	\N	2025-12-11 21:59:37	2025-12-11 21:59:37	29	Español	2	jugadores/fotos/87_1765490377_David.jpg
80	Dominik	Greif	12	\N	2025-12-11 21:59:37	2025-12-11 21:59:37	29	Danes	8	jugadores/fotos/80_1765490377_Dominik.jpg
97	Antonio	Sánchez	8	\N	2025-12-11 21:59:37	2025-12-11 21:59:37	29	Español	2	jugadores/fotos/Antonios.jpg
105	Abdón	Prats	2	\N	2025-12-11 21:59:37	2025-12-11 21:59:37	29	Español	2	jugadores/fotos/105_1765490377_Abdón.jpg
99	Chiquinho	Dasilva	7	\N	2025-12-11 21:59:37	2025-12-11 21:59:37	29	Frances	11	jugadores/fotos/99_1765490377_Chiquinho.jpg
104	Cyle	Larin	2	\N	2025-12-11 21:59:37	2025-12-11 21:59:37	29	Español	2	jugadores/fotos/104_1765490377_Cyle.jpg
98	Dani	Rodríguez	9	\N	2025-12-11 21:59:37	2025-12-11 21:59:37	29	Español	2	jugadores/fotos/98_1765490377_Dani.jpg
82	Iván	Cuellar	12	\N	2025-12-11 21:59:37	2025-12-11 21:59:37	29	Español	2	jugadores/fotos/82_1765490377_Iván.jpg
89	Johan	Mojica	5	\N	2025-12-11 21:59:37	2025-12-11 21:59:37	29	Español	2	jugadores/fotos/89_1765490377_Johan.jpg
84	José	Copete	3	\N	2025-12-11 21:59:37	2025-12-11 21:59:37	29	Español	2	jugadores/fotos/84_1765490377_José.jpg
81	Leo	Roman	12	\N	2025-12-11 21:59:37	2025-12-11 21:59:37	29	Español	2	jugadores/fotos/81_1765490377_Leo.jpg
96	Manu	Morlanes	8	\N	2025-12-11 21:59:37	2025-12-11 21:59:37	29	Español	2	jugadores/fotos/96_1765490377_Manu.jpg
106	Marc	Doménech	2	\N	2025-12-11 21:59:37	2025-12-11 21:59:37	29	Español	2	jugadores/fotos/106_1765490377_Marc.jpg
83	Martin	Valjent	3	\N	2025-12-11 21:59:37	2025-12-11 21:59:37	29	Danes	8	jugadores/fotos/83_1765490377_Martin.jpg
92	Mateu	Morey	6	\N	2025-12-11 21:59:37	2025-12-11 21:59:37	29	Español	2	jugadores/fotos/92_1765490377_Mateu.jpg
94	Omar	Mascarell	8	\N	2025-12-11 21:59:37	2025-12-11 21:59:37	29	Español	2	jugadores/fotos/94_1765490377_Omar.jpg
91	Pablo	Mafeo	6	\N	2025-12-11 21:59:37	2025-12-11 21:59:37	29	Español	2	jugadores/fotos/91_1765490377_Pablo.jpg
100	Robert	Navarro	4	\N	2025-12-11 21:59:37	2025-12-11 21:59:37	29	Español	2	jugadores/fotos/100_1765490377_Robert.jpg
88	Sebas	Wade	3	\N	2025-12-11 21:59:37	2025-12-11 21:59:37	29	Español	2	jugadores/fotos/88_1765490377_Sebas.jpg
95	Sergi	Darder	8	\N	2025-12-11 21:59:37	2025-12-11 21:59:37	29	Español	2	jugadores/fotos/95_1765490377_Sergi.jpg
85	Siebe	Van der Heyden	3	\N	2025-12-11 21:59:37	2025-12-11 21:59:38	29	Nerlandes	4	jugadores/fotos/85_1765490377_Siebe.jpg
101	Takuma	Asano	4	\N	2025-12-11 21:59:37	2025-12-11 21:59:38	29	Español	2	jugadores/fotos/101_1765490378_Takuma.jpg
90	Toni	Lato	5	\N	2025-12-11 21:59:37	2025-12-11 21:59:38	29	Español	2	jugadores/fotos/90_1765490378_Toni.jpg
102	Varely	Fernández	4	\N	2025-12-11 21:59:37	2025-12-11 21:59:38	29	Español	2	jugadores/fotos/102_1765490378_Varely.jpg
103	Vedat	Muriqi	2	\N	2025-12-11 21:59:37	2025-12-11 21:59:38	29	Español	2	jugadores/fotos/103_1765490378_Vedat.jpg
108	Iñigo	Martinez	3	\N	2025-12-13 04:55:04	2025-12-13 04:55:04	3	Española	2	jugadores/V8jbCFpXwuCUSyUUUQvVZqYMLDXnfVSKTNFc9D5L.png
110	Ansu	Fati	7	\N	2025-12-13 04:57:54	2025-12-13 04:57:54	3	Española	2	jugadores/9Okbjh1i9DLYoGwSTipQNrSI9RO9jZSCQIQi5iqj.png
112	Dani	Olmo	9	\N	2025-12-13 10:05:36	2025-12-13 10:05:36	3	Española	2	jugadores/1HR6v4jd4FnxblTUvkz1B9dvLQMOwvuLT6cIHZmA.png
125	Juan	Cruz	5	\N	2025-12-13 10:34:35	2025-12-13 10:34:35	28	española	2	jugadores/fotos/Juan.jpg
126	Nacho	Vidal	6	\N	2025-12-13 10:34:35	2025-12-13 10:34:35	28	española	2	jugadores/fotos/Nacho.jpg
127	Rubén	Peña	6	\N	2025-12-13 10:34:35	2025-12-13 10:34:35	28	española	2	jugadores/fotos/Rubén.jpg
128	Unai	García	3	\N	2025-12-13 10:34:35	2025-12-13 10:34:35	28	española	2	jugadores/fotos/Unai.jpg
129	Aimar	Oroz	8	\N	2025-12-13 10:34:35	2025-12-13 10:34:35	28	estadounidense	217	jugadores/fotos/Aimar.jpg
130	Asier	Osambela	10	\N	2025-12-13 10:34:35	2025-12-13 10:34:35	28	española	2	jugadores/fotos/Asier.jpg
131	Iker	Muñoz	8	\N	2025-12-13 10:34:35	2025-12-13 10:34:35	28	española	2	jugadores/fotos/Iker.jpg
132	Javi	Martínez	8	\N	2025-12-13 10:34:35	2025-12-13 10:34:35	28	española	2	jugadores/fotos/Javi.jpg
133	Jon	Moncayola	8	\N	2025-12-13 10:34:35	2025-12-13 10:34:35	28	española	2	jugadores/fotos/JonM.jpg
134	Lucas	Torró	8	\N	2025-12-13 10:34:35	2025-12-13 10:34:35	28	española	2	jugadores/fotos/Lucas.jpg
135	Moi	Gómez	9	\N	2025-12-13 10:34:35	2025-12-13 10:34:35	28	española	2	jugadores/fotos/Moi.jpg
136	Pablo	Ibáñez	8	\N	2025-12-13 10:34:35	2025-12-13 10:34:35	28	estadounidense	217	jugadores/fotos/Pablo.jpg
137	Rubén	García	7	\N	2025-12-13 10:34:35	2025-12-13 10:34:35	28	española	2	jugadores/fotos/Rubén.jpg
138	Ante	Budimir	2	\N	2025-12-13 10:34:35	2025-12-13 10:34:35	28	croata	76	jugadores/fotos/Ante.jpg
139	Bryan	Zaragoza	7	\N	2025-12-13 10:34:35	2025-12-13 10:34:35	28	estadounidense	217	jugadores/fotos/Bryan.jpg
140	Carlos	Lumbreras	4	\N	2025-12-13 10:34:35	2025-12-13 10:34:35	28	estadounidense	217	jugadores/fotos/Carlos.jpg
141	Iker	Benito	4	\N	2025-12-13 10:34:35	2025-12-13 10:34:35	28	estadounidense	217	jugadores/fotos/Iker.jpg
142	Jose	Arnáiz	9	\N	2025-12-13 10:34:35	2025-12-13 10:34:35	28	española	2	jugadores/fotos/Jose.jpg
143	Kike	Barja	4	\N	2025-12-13 10:34:35	2025-12-13 10:34:35	28	española	2	jugadores/fotos/Kike.jpg
144	Raul	García	2	\N	2025-12-13 10:34:35	2025-12-13 10:34:35	28	estadounidense	217	jugadores/fotos/Raul.jpg
145	Sixtus	Ogbuehi	2	\N	2025-12-13 10:34:35	2025-12-13 10:34:35	28	nigeriana	145	jugadores/fotos/Sixtus.jpg
\.


--
-- TOC entry 5230 (class 0 OID 49156)
-- Dependencies: 218
-- Data for Name: migrations; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.migrations (id, migration, batch) FROM stdin;
1	2014_10_12_000000_create_users_table	1
2	2014_10_12_100000_create_password_reset_tokens_table	1
3	2019_08_19_000000_create_failed_jobs_table	1
4	2019_12_14_000001_create_personal_access_tokens_table	1
5	2025_09_18_153817_create_roles_table	2
6	2025_09_18_153827_create_permisos_table	2
7	2025_09_18_153832_create_role_permiso_table	2
8	2025_09_18_153842_add_fields_to_users_table	2
9	2025_09_18_153923_create_analisis_tacticos_table	2
10	2025_09_18_153929_create_rivales_table	2
11	2025_09_18_153934_create_tacticas_predefinidas_table	2
12	2025_09_18_153939_create_historial_enfrentamientos_table	2
13	2025_09_18_153945_create_foro_posts_table	2
14	2025_09_18_153950_create_foro_comentarios_table	2
15	2025_09_18_153955_create_comparaciones_table	2
16	2025_10_20_013609_create_alineaciones_table	3
17	2025_10_20_035728_create_tipos_jugadores_table	4
18	2025_10_20_035912_create_jugadores_table	4
19	2025_10_21_052324_create_tacticas_predefinidas_table	5
20	2025_10_21_052552_create_tactica_jugador_table	6
21	2025_11_10_051345_create_tipos_estadisticas_table	7
22	2025_11_10_053454_create_estadisticas_jugador_partido_table	8
23	2025_11_10_060729_change_valor_to_string_in_estadisticas_jugador_partido_table	9
24	2025_11_11_051252_create_partidos_table	10
25	2025_11_11_051349_add_partido_id_to_estadisticas_jugador_partido_table	11
26	2025_11_12_202037_create_equipos_table	12
27	2025_11_12_202258_add_equipo_id_to_jugadores_table	13
28	2025_11_13_000422_add_posiciones_to_tacticas_predefinidas	14
29	2025_11_13_001618_add_user_id_to_tacticas_predefinidas_table	15
30	2025_11_13_061044_add_linea_defensiva_to_tacticas_predefinidas	16
31	2025_11_13_062649_create_estilos_ofensivos_table	17
32	2025_11_13_062822_create_estilos_defensivos_table	18
33	2025_11_13_062851_create_roles_balon_parado_table	19
34	2025_11_13_062947_create_instrucciones_individuales_table	20
35	2025_11_13_063016_create_instrucciones_portero_table	20
36	2025_11_13_063101_add_estilos_to_tacticas_predefinidas_table	21
37	2025_11_13_151651_add_equipo_y_alineacion_to_tacticas_predefinidas	22
38	2025_11_20_125934_remove_partido_id_from_estadisticas_jugador_partido	23
39	2025_11_20_133150_create_competiciones_table	24
40	2025_11_20_142723_add_imagen_to_competiciones_table	25
41	2025_11_20_150113_create_partidos_table	26
42	2025_11_20_165759_add_partido_id_to_estadisticas_jugador_partido_table	27
43	2025_11_27_060643_create_federacions_table	28
44	2025_11_27_061016_add_federacion_id_to_equipos_table	28
45	2025_11_27_065007_add_divisiones_to_federaciones_table	29
46	2025_11_27_070458_create_divisions_table	30
47	2025_11_27_070755_add_division_id_to_equipos_table	30
48	2025_11_27_082451_add_nivel_to_divisiones_table	31
49	2025_11_27_084607_add_federacion_division_ambito_to_competiciones_table	32
50	2025_11_27_092042_create_confederaciones_table	33
51	2025_11_27_092147_add_confederacion_id_to_federaciones_table	33
52	2025_11_27_092212_add_confederacion_id_to_competiciones_table	33
53	2025_11_27_110739_add_formato_and_niveles_to_competiciones_table	34
54	2025_11_27_114601_create_competicion_equipo_table	35
55	2025_12_04_144046_create_seleccions_table	36
56	2025_12_04_144125_add_nacionalidad_to_jugadores_table	36
57	2025_12_11_020437_create_estadios_table	37
58	2026_05_19_025908_add_tacticas_ia_id_to_equipos_table	38
\.


--
-- TOC entry 5285 (class 0 OID 123431)
-- Dependencies: 273
-- Data for Name: partidos; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.partidos (id, competicion_id, equipo_local_id, equipo_visitante_id, fecha, estadio, fase, estado_partido, marcador_local, marcador_visitante, notas, created_at, updated_at) FROM stdin;
17	6	24	23	2024-08-16 19:00:00	\N	Jornada 1	finalizado	2	1		2025-12-12 17:09:12	2025-12-12 17:09:12
19	6	28	27	2024-08-17 19:00:00	\N	Jornada 1	finalizado	1	1		2025-12-12 17:09:12	2025-12-12 17:09:12
20	6	35	3	2024-08-17 21:00:00	\N	Jornada 1	finalizado	1	2		2025-12-12 17:09:12	2025-12-12 17:09:12
21	6	31	32	2024-08-18 18:00:00	\N	Jornada 1	finalizado	1	2		2025-12-12 17:09:12	2025-12-12 17:09:12
22	6	29	5	2024-08-18 20:30:00	\N	Jornada 1	finalizado	1	1		2025-12-12 17:09:12	2025-12-12 17:09:12
25	14	3	22	2025-01-08 00:00:00	Spotify Camp Nou	Semifinal	programado	2	0	\N	2025-12-13 04:35:12	2025-12-13 04:35:27
24	14	5	29	2025-01-09 00:00:00	Bernabéu	Semifinal	finalizado	3	0	\N	2025-12-13 04:33:16	2025-12-13 04:35:38
15	6	22	25	2024-08-15 00:00:00	San Mamés	Jornada 1	finalizado	1	1	\N	2025-12-12 17:09:12	2025-12-13 04:36:20
16	6	17	26	2024-08-15 00:00:00	Benito Villamarín	Jornada 1	finalizado	1	1	\N	2025-12-12 17:09:12	2025-12-13 04:42:13
\.


--
-- TOC entry 5233 (class 0 OID 49173)
-- Dependencies: 221
-- Data for Name: password_reset_tokens; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.password_reset_tokens (email, token, created_at) FROM stdin;
\.


--
-- TOC entry 5241 (class 0 OID 49214)
-- Dependencies: 229
-- Data for Name: permisos; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.permisos (id, nombre, created_at, updated_at) FROM stdin;
\.


--
-- TOC entry 5237 (class 0 OID 49193)
-- Dependencies: 225
-- Data for Name: personal_access_tokens; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.personal_access_tokens (id, tokenable_type, tokenable_id, name, token, abilities, last_used_at, expires_at, created_at, updated_at) FROM stdin;
\.


--
-- TOC entry 5247 (class 0 OID 49260)
-- Dependencies: 235
-- Data for Name: rivales; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.rivales (id, analisis_id, nombre_equipo, estilo_juego, puntos_fuertes, puntos_debiles, created_at, updated_at) FROM stdin;
\.


--
-- TOC entry 5243 (class 0 OID 49223)
-- Dependencies: 231
-- Data for Name: role_permiso; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.role_permiso (id, role_id, permiso_id, created_at, updated_at) FROM stdin;
\.


--
-- TOC entry 5239 (class 0 OID 49205)
-- Dependencies: 227
-- Data for Name: roles; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.roles (id, nombre, created_at, updated_at) FROM stdin;
1	admin	2025-09-24 00:50:27	2025-09-24 00:50:27
2	entrenador	2025-09-24 00:50:27	2025-09-24 00:50:27
3	analista	2025-09-24 00:50:27	2025-09-24 00:50:27
4	aficionado	2025-09-24 00:50:27	2025-09-24 00:50:27
\.


--
-- TOC entry 5277 (class 0 OID 107076)
-- Dependencies: 265
-- Data for Name: roles_balon_parado; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.roles_balon_parado (id, tactica_predefinida_id, jugador_id, tipo_rol, created_at, updated_at) FROM stdin;
43	25	11	faltas	2025-12-04 16:39:43	2025-12-04 16:39:43
44	25	1	penales	2025-12-04 16:39:43	2025-12-04 16:39:43
45	25	10	corner_derecho	2025-12-04 16:39:43	2025-12-04 16:39:43
46	25	8	corner_izquierdo	2025-12-04 16:39:43	2025-12-04 16:39:43
71	28	11	faltas	2025-12-14 08:47:54	2025-12-14 08:47:54
72	28	1	penales	2025-12-14 08:47:54	2025-12-14 08:47:54
73	28	10	corner_derecho	2025-12-14 08:47:54	2025-12-14 08:47:54
74	28	8	corner_izquierdo	2025-12-14 08:47:54	2025-12-14 08:47:54
75	29	89	faltas	2025-12-15 22:36:05	2025-12-15 22:36:05
76	29	104	penales	2025-12-15 22:36:05	2025-12-15 22:36:05
77	29	87	corner_derecho	2025-12-15 22:36:05	2025-12-15 22:36:05
78	29	98	corner_izquierdo	2025-12-15 22:36:05	2025-12-15 22:36:05
79	30	20	faltas	2026-01-30 23:42:26	2026-01-30 23:42:26
80	30	6	penales	2026-01-30 23:42:26	2026-01-30 23:42:26
81	30	5	corner_derecho	2026-01-30 23:42:26	2026-01-30 23:42:26
82	30	109	corner_izquierdo	2026-01-30 23:42:26	2026-01-30 23:42:26
86	31	10	faltas	2026-02-20 21:47:58	2026-02-20 21:47:58
87	31	1	penales	2026-02-20 21:47:58	2026-02-20 21:47:58
88	31	9	corner_izquierdo	2026-02-20 21:47:58	2026-02-20 21:47:58
\.


--
-- TOC entry 5295 (class 0 OID 164382)
-- Dependencies: 283
-- Data for Name: selecciones; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.selecciones (id, nombre, pais, codigo_fifa, entrenador, confederacion_id, bandera, created_at, updated_at) FROM stdin;
6	Selección de fútbol de Alemania	Alemania	GER	Julian Nagelsmann	1	selecciones/vE3XMC8MSdXBntNtkf0NvivHenKkYeR6unXzBGef.png	2025-12-04 15:38:18	2025-12-13 06:28:39
13	Selección de fútbol de Argentina	Argentina	ARG	Lionel Scaloni	4	selecciones/WPbt6BuAxnfFK9E3c6QVzdxoBqUSku3TwTjpkQ6a.png	2025-12-13 01:34:28	2025-12-13 06:29:06
204	Selección de fútbol de Anguila	Anguila	AIA	Kieron Richardson	7	selecciones/AIA.png	2025-12-13 03:32:59	2025-12-13 03:32:59
205	Selección de fútbol de Antigua y Barbuda	Antigua y Barbuda	ATG	Jacques Passy	7	selecciones/ATG.png	2025-12-13 03:32:59	2025-12-13 03:32:59
111	Selección de fútbol de Argelia	Argelia	ALG	Vladimir Petković	5	selecciones/ALG.png	2025-12-13 02:34:13	2025-12-13 02:34:13
112	Selección de fútbol de Angola	Angola	ANG	Pedro Gonçalves	5	selecciones/ANG.png	2025-12-13 02:34:13	2025-12-13 02:34:13
5	Selección de fútbol de Brasil	Brasil	BRA	Carlo Ancelotti	4	selecciones/a18ScBEoUcMbDpfrrEmGO8bkFgYrr1fKteMeS7oW.png	2025-12-04 15:36:23	2025-12-13 06:57:51
15	Selección de fútbol de Chile	Chile	CHI	Ricardo Gareca	4	selecciones/Ru5VCNFOy4PYvE7dQhOq7KU2zSIXDDeRqYNGzrUV.png	2025-12-13 01:34:28	2025-12-13 06:58:42
16	Selección de fútbol de Colombia	Colombia	COL	Néstor Lorenzo	4	selecciones/OT9zvF6hELxFvLwM1wSAo1CGUJR6FXGX6BVqrGUR.png	2025-12-13 01:34:28	2025-12-13 06:59:08
8	Selección de fútbol de Dinamarca	Dinamarca	DEN	Parken Stadion	1	selecciones/qs8HT4CDmeJu78hUwUszjtyIdXIBDJFBJ7H6vNVM.png	2025-12-04 15:42:07	2025-12-13 07:01:29
2	Selección Española de Fútbol	España	ESP	Luis de la Fuente	1	selecciones/q3JcrlYcVMynDmV20decyleG75cZzV1vTWAdiiZn.png	2025-12-04 14:53:11	2025-12-13 07:02:46
11	Selección de fútbol de Francia	Francia	FRA	Didier Deschamps	1	selecciones/6dcEOayqfpSdu41puKrHU7o1ljt0wxYBpIxVFipd.png	2025-12-04 15:52:32	2025-12-13 07:03:05
3	Selección de fútbol de Inglaterra	Inglaterra	ENG	Thomas Tuchel	1	selecciones/NIVGFnbTuA9fhI7zZ9mOyaalNSO3fr1Oh6vy3syd.png	2025-12-04 15:32:17	2025-12-13 07:03:33
4	Selección de fútbol de los Países Bajos	Países Bajos	NED	Ronald Koeman	1	selecciones/Sk08nVb38t7qyz4WXKYC49j1xwaCf9kk8H4WC06f.jpg	2025-12-04 15:34:59	2025-12-13 07:04:13
10	Selección de fútbol de Polonia	Polonia	POL	Jan Urban	1	selecciones/r8nyTx5NfbJZF1CHdrBP1s10Tzz35xoqpVEGUVFR.png	2025-12-04 15:46:08	2025-12-13 07:05:34
9	Selección de fútbol de Suecia	Suecia	SWE	Graham Potter	1	selecciones/fySfIduntey9h5T3VUnR8anOIzpWH9mb5VZSvZzb.png	2025-12-04 15:43:36	2025-12-13 07:08:04
7	Selección de fútbol de Uruguay	Uruguay	URU	Marcelo Bielsa	4	selecciones/aW7QYmq1TvKM2SptT56ZzAcnhaig3HRXjEULDhKc.png	2025-12-04 15:39:58	2025-12-13 07:08:38
206	Selección de fútbol de Aruba	Aruba	ARU	Gonzalo Roig	7	selecciones/ARU.png	2025-12-13 03:32:59	2025-12-13 03:32:59
207	Selección de fútbol de Bahamas	Bahamas	BAH	Nesley Jean	7	selecciones/BAH.png	2025-12-13 03:32:59	2025-12-13 03:32:59
132	Selección de fútbol de Kenia	Kenia	KEN	Engin Firat	5	selecciones/KEN.png	2025-12-13 02:34:13	2025-12-13 02:34:13
133	Selección de fútbol de Lesoto	Lesoto	LES	Leslie Notsi	5	selecciones/LES.png	2025-12-13 02:34:13	2025-12-13 02:34:13
134	Selección de fútbol de Liberia	Liberia	LBR	Mario Marinica	5	selecciones/LBR.png	2025-12-13 02:34:13	2025-12-13 02:34:13
135	Selección de fútbol de Libia	Libia	LBY	Nasser Al-Hadhiri	5	selecciones/LBY.png	2025-12-13 02:34:13	2025-12-13 02:34:13
136	Selección de fútbol de Madagascar	Madagascar	MAD	Romuald Rakotondrabe	5	selecciones/MAD.png	2025-12-13 02:34:13	2025-12-13 02:34:13
137	Selección de fútbol de Malaui	Malaui	MWI	Patrick Mabedi	5	selecciones/MWI.png	2025-12-13 02:34:13	2025-12-13 02:34:13
138	Selección de fútbol de Malí	Malí	MLI	Eric Chelle	5	selecciones/MLI.png	2025-12-13 02:34:13	2025-12-13 02:34:13
139	Selección de fútbol de Marruecos	Marruecos	MAR	Walid Regragui	5	selecciones/MAR.png	2025-12-13 02:34:13	2025-12-13 02:34:13
140	Selección de fútbol de Mauricio	Mauricio	MRI	Guillaume Moullec	5	selecciones/MRI.png	2025-12-13 02:34:13	2025-12-13 02:34:13
141	Selección de fútbol de Mauritania	Mauritania	MTN	Amir Abdou	5	selecciones/MTN.png	2025-12-13 02:34:13	2025-12-13 02:34:13
142	Selección de fútbol de Mozambique	Mozambique	MOZ	Chiquinho Conde	5	selecciones/MOZ.png	2025-12-13 02:34:13	2025-12-13 02:34:13
143	Selección de fútbol de Namibia	Namibia	NAM	Collin Benjamin	5	selecciones/NAM.png	2025-12-13 02:34:13	2025-12-13 02:34:13
144	Selección de fútbol de Níger	Níger	NIG	Badou Zaki	5	selecciones/NIG.png	2025-12-13 02:34:13	2025-12-13 02:34:13
145	Selección de fútbol de Nigeria	Nigeria	NGA	Finidi George	5	selecciones/NGA.png	2025-12-13 02:34:13	2025-12-13 02:34:13
146	Selección de fútbol de República Centroafricana	República Centroafricana	CTA	Raoul Savoy	5	selecciones/CTA.png	2025-12-13 02:34:13	2025-12-13 02:34:13
147	Selección de fútbol de República Democrática del Congo	República Democrática del Congo	COD	Sébastien Desabre	5	selecciones/COD.png	2025-12-13 02:34:13	2025-12-13 02:34:13
148	Selección de fútbol de Ruanda	Ruanda	RWA	Torsten Spittler	5	selecciones/RWA.png	2025-12-13 02:34:13	2025-12-13 02:34:13
149	Selección de fútbol de Santo Tomé y Príncipe	Santo Tomé y Príncipe	STP	Ricardo Monsanto	5	selecciones/STP.png	2025-12-13 02:34:13	2025-12-13 02:34:13
150	Selección de fútbol de Senegal	Senegal	SEN	Aliou Cissé	5	selecciones/SEN.png	2025-12-13 02:34:13	2025-12-13 02:34:13
151	Selección de fútbol de Seychelles	Seychelles	SEY	Ralph Jean-Louis	5	selecciones/SEY.png	2025-12-13 02:34:13	2025-12-13 02:34:13
152	Selección de fútbol de Sierra Leona	Sierra Leona	SLE	Amidu Karim	5	selecciones/SLE.png	2025-12-13 02:34:13	2025-12-13 02:34:13
153	Selección de fútbol de Sudáfrica	Sudáfrica	RSA	Hugo Broos	5	selecciones/RSA.png	2025-12-13 02:34:13	2025-12-13 02:34:13
154	Selección de fútbol de Sudán	Sudán	SDN	Kwesi Appiah	5	selecciones/SDN.png	2025-12-13 02:34:13	2025-12-13 02:34:13
155	Selección de fútbol de Sudán del Sur	Sudán del Sur	SSD	Nicolas Dupuis	5	selecciones/SSD.png	2025-12-13 02:34:13	2025-12-13 02:34:13
156	Selección de fútbol de Tanzania	Tanzania	TAN	Hemed Morocco	5	selecciones/TAN.png	2025-12-13 02:34:13	2025-12-13 02:34:13
157	Selección de fútbol de Togo	Togo	TOG	Paulo Duarte	5	selecciones/TOG.png	2025-12-13 02:34:13	2025-12-13 02:34:13
158	Selección de fútbol de Túnez	Túnez	TUN	Montasser Louhichi	5	selecciones/TUN.png	2025-12-13 02:34:13	2025-12-13 02:34:13
159	Selección de fútbol de Uganda	Uganda	UGA	Paul Put	5	selecciones/UGA.png	2025-12-13 02:34:13	2025-12-13 02:34:13
208	Selección de fútbol de Barbados	Barbados	BRB	Kent Hall	7	selecciones/BRB.png	2025-12-13 03:32:59	2025-12-13 03:32:59
209	Selección de fútbol de Belice	Belice	BLZ	David Pérez	7	selecciones/BLZ.png	2025-12-13 03:32:59	2025-12-13 03:32:59
210	Selección de fútbol de Bermudas	Bermudas	BER	Michael Findlay	7	selecciones/BER.png	2025-12-13 03:32:59	2025-12-13 03:32:59
211	Selección de fútbol de Canadá	Canadá	CAN	Jesse Marsch	7	selecciones/CAN.png	2025-12-13 03:32:59	2025-12-13 03:32:59
212	Selección de fútbol de Costa Rica	Costa Rica	CRC	Gustavo Alfaro	7	selecciones/CRC.png	2025-12-13 03:32:59	2025-12-13 03:32:59
213	Selección de fútbol de Cuba	Cuba	CUB	Yunielys Castillo	7	selecciones/CUB.png	2025-12-13 03:32:59	2025-12-13 03:32:59
66	Selección de fútbol de Albania	Albania	ALB	Sylvinho	1	selecciones/ALB.png	2025-12-13 01:49:58	2025-12-13 01:49:58
67	Selección de fútbol de Andorra	Andorra	AND	Koldo Álvarez	1	selecciones/AND.png	2025-12-13 01:49:58	2025-12-13 01:49:58
68	Selección de fútbol de Armenia	Armenia	ARM	Oleksandr Petrakov	1	selecciones/ARM.png	2025-12-13 01:49:58	2025-12-13 01:49:58
69	Selección de fútbol de Austria	Austria	AUT	Ralf Rangnick	1	selecciones/AUT.png	2025-12-13 01:49:58	2025-12-13 01:49:58
70	Selección de fútbol de Azerbaiyán	Azerbaiyán	AZE	Gianni De Biasi	1	selecciones/AZE.png	2025-12-13 01:49:58	2025-12-13 01:49:58
71	Selección de fútbol de Bélgica	Bélgica	BEL	Domenico Tedesco	1	selecciones/BEL.png	2025-12-13 01:49:58	2025-12-13 01:49:58
72	Selección de fútbol de Bielorrusia	Bielorrusia	BLR	Carlos Alós	1	selecciones/BLR.png	2025-12-13 01:49:58	2025-12-13 01:49:58
73	Selección de fútbol de Bosnia y Herzegovina	Bosnia y Herzegovina	BIH	Sergej Barbarez	1	selecciones/BIH.png	2025-12-13 01:49:58	2025-12-13 01:49:58
74	Selección de fútbol de Bulgaria	Bulgaria	BUL	Ilian Iliev	1	selecciones/BUL.png	2025-12-13 01:49:58	2025-12-13 01:49:58
75	Selección de fútbol de Chipre	Chipre	CYP	Temur Ketsbaia	1	selecciones/CYP.png	2025-12-13 01:49:58	2025-12-13 01:49:58
76	Selección de fútbol de Croacia	Croacia	CRO	Zlatko Dalić	1	selecciones/CRO.png	2025-12-13 01:49:58	2025-12-13 01:49:58
77	Selección de fútbol de Escocia	Escocia	SCO	Steve Clarke	1	selecciones/SCO.png	2025-12-13 01:49:58	2025-12-13 01:49:58
78	Selección de fútbol de Eslovaquia	Eslovaquia	SVK	Francesco Calzona	1	selecciones/SVK.png	2025-12-13 01:49:58	2025-12-13 01:49:58
79	Selección de fútbol de Eslovenia	Eslovenia	SVN	Matjaž Kek	1	selecciones/SVN.png	2025-12-13 01:49:58	2025-12-13 01:49:58
80	Selección de fútbol de Estonia	Estonia	EST	Thomas Häberli	1	selecciones/EST.png	2025-12-13 01:49:58	2025-12-13 01:49:58
81	Selección de fútbol de Finlandia	Finlandia	FIN	Markku Kanerva	1	selecciones/FIN.png	2025-12-13 01:49:58	2025-12-13 01:49:58
82	Selección de fútbol de Georgia	Georgia	GEO	Willy Sagnol	1	selecciones/GEO.png	2025-12-13 01:49:58	2025-12-13 01:49:58
214	Selección de fútbol de Curazao	Curazao	CUW	Dick Advocaat	7	selecciones/CUW.png	2025-12-13 03:32:59	2025-12-13 03:32:59
83	Selección de fútbol de Gales	Gales	WAL	Rob Page	1	selecciones/WAL.png	2025-12-13 01:49:58	2025-12-13 01:49:58
84	Selección de fútbol de Grecia	Grecia	GRE	Gustavo Poyet	1	selecciones/GRE.png	2025-12-13 01:49:58	2025-12-13 01:49:58
85	Selección de fútbol de Hungría	Hungría	HUN	Marco Rossi	1	selecciones/HUN.png	2025-12-13 01:49:58	2025-12-13 01:49:58
86	Selección de fútbol de Irlanda	Irlanda	IRL	Heimir Hallgrímsson	1	selecciones/IRL.png	2025-12-13 01:49:58	2025-12-13 01:49:58
87	Selección de fútbol de Islandia	Islandia	ISL	Åge Hareide	1	selecciones/ISL.png	2025-12-13 01:49:58	2025-12-13 01:49:58
88	Selección de fútbol de Israel	Israel	ISR	Alon Hazan	1	selecciones/ISR.png	2025-12-13 01:49:58	2025-12-13 01:49:58
89	Selección de fútbol de Italia	Italia	ITA	Luciano Spalletti	1	selecciones/ITA.png	2025-12-13 01:49:58	2025-12-13 01:49:58
90	Selección de fútbol de Kazajistán	Kazajistán	KAZ	Magomed Adiev	1	selecciones/KAZ.png	2025-12-13 01:49:58	2025-12-13 01:49:58
91	Selección de fútbol de Kosovo	Kosovo	KOS	Franco Foda	1	selecciones/KOS.png	2025-12-13 01:49:58	2025-12-13 01:49:58
92	Selección de fútbol de Letonia	Letonia	LAT	Dainis Kazakevics	1	selecciones/LAT.png	2025-12-13 01:49:58	2025-12-13 01:49:58
93	Selección de fútbol de Liechtenstein	Liechtenstein	LIE	Konrad Fünfstück	1	selecciones/LIE.png	2025-12-13 01:49:58	2025-12-13 01:49:58
94	Selección de fútbol de Lituania	Lituania	LTU	Edgaras Jankauskas	1	selecciones/LTU.png	2025-12-13 01:49:58	2025-12-13 01:49:58
95	Selección de fútbol de Luxemburgo	Luxemburgo	LUX	Luc Holtz	1	selecciones/LUX.png	2025-12-13 01:49:58	2025-12-13 01:49:58
96	Selección de fútbol de Malta	Malta	MLT	Michele Marcolini	1	selecciones/MLT.png	2025-12-13 01:49:58	2025-12-13 01:49:58
97	Selección de fútbol de Moldavia	Moldavia	MDA	Serghei Cleșcenco	1	selecciones/MDA.png	2025-12-13 01:49:58	2025-12-13 01:49:58
98	Selección de fútbol de Montenegro	Montenegro	MNE	Robert Prosinečki	1	selecciones/MNE.png	2025-12-13 01:49:58	2025-12-13 01:49:58
99	Selección de fútbol de Macedonia del Norte	Macedonia del Norte	MKD	Blagoja Milevski	1	selecciones/MKD.png	2025-12-13 01:49:58	2025-12-13 01:49:58
100	Selección de fútbol de Noruega	Noruega	NOR	Ståle Solbakken	1	selecciones/NOR.png	2025-12-13 01:49:58	2025-12-13 01:49:58
101	Selección de fútbol de Portugal	Portugal	POR	Roberto Martínez	1	selecciones/POR.png	2025-12-13 01:49:58	2025-12-13 01:49:58
102	Selección de fútbol de Rumanía	Rumanía	ROU	Edward Iordănescu	1	selecciones/ROU.png	2025-12-13 01:49:58	2025-12-13 01:49:58
103	Selección de fútbol de San Marino	San Marino	SMR	Fabrizio Costantini	1	selecciones/SMR.png	2025-12-13 01:49:58	2025-12-13 01:49:58
104	Selección de fútbol de Serbia	Serbia	SRB	Dragan Stojković	1	selecciones/SRB.png	2025-12-13 01:49:58	2025-12-13 01:49:58
105	Selección de fútbol de Suiza	Suiza	SUI	Murat Yakin	1	selecciones/SUI.png	2025-12-13 01:49:58	2025-12-13 01:49:58
106	Selección de fútbol de Turquía	Turquía	TUR	Vincenzo Montella	1	selecciones/TUR.png	2025-12-13 01:49:58	2025-12-13 01:49:58
107	Selección de fútbol de Ucrania	Ucrania	UKR	Serhiy Rebrov	1	selecciones/UKR.png	2025-12-13 01:49:58	2025-12-13 01:49:58
108	Selección de fútbol de República Checa	República Checa	CZE	Ivan Hašek	1	selecciones/CZE.png	2025-12-13 01:49:58	2025-12-13 01:49:58
109	Selección de fútbol de Islas Feroe	Islas Feroe	FRO	Håkan Ericson	1	selecciones/FRO.png	2025-12-13 01:49:58	2025-12-13 01:49:58
110	Selección de fútbol de Irlanda del Norte	Irlanda del Norte	NIR	Michael O’Neill	1	selecciones/NIR.png	2025-12-13 01:49:58	2025-12-13 01:49:58
14	Selección de fútbol de Bolivia	Bolivia	BOL	Óscar Villegas	4	selecciones/BbmWmK97V1f3W0jyomKyoqtKTAM3Kxo8CLqNVdq3.png	2025-12-13 01:34:28	2025-12-13 06:29:25
113	Selección de fútbol de Benín	Benín	BEN	Gernot Rohr	5	selecciones/BEN.png	2025-12-13 02:34:13	2025-12-13 02:34:13
114	Selección de fútbol de Botsuana	Botsuana	BOT	Didier Gomes Da Rosa	5	selecciones/BOT.png	2025-12-13 02:34:13	2025-12-13 02:34:13
115	Selección de fútbol de Burkina Faso	Burkina Faso	BFA	Brama Traoré	5	selecciones/BFA.png	2025-12-13 02:34:13	2025-12-13 02:34:13
116	Selección de fútbol de Burundi	Burundi	BDI	Etienne Ndayiragije	5	selecciones/BDI.png	2025-12-13 02:34:13	2025-12-13 02:34:13
117	Selección de fútbol de Cabo Verde	Cabo Verde	CPV	Bubista	5	selecciones/CPV.png	2025-12-13 02:34:13	2025-12-13 02:34:13
118	Selección de fútbol de Camerún	Camerún	CMR	Marc Brys	5	selecciones/CMR.png	2025-12-13 02:34:13	2025-12-13 02:34:13
119	Selección de fútbol de Chad	Chad	CHA	Kevin Nicaise	5	selecciones/CHA.png	2025-12-13 02:34:13	2025-12-13 02:34:13
120	Selección de fútbol de Comoras	Comoras	COM	Stefano Cusin	5	selecciones/COM.png	2025-12-13 02:34:13	2025-12-13 02:34:13
121	Selección de fútbol de Congo	Congo	CGO	Isaac Ngata	5	selecciones/CGO.png	2025-12-13 02:34:13	2025-12-13 02:34:13
122	Selección de fútbol de Costa de Marfil	Costa de Marfil	CIV	Emerse Faé	5	selecciones/CIV.png	2025-12-13 02:34:13	2025-12-13 02:34:13
123	Selección de fútbol de Egipto	Egipto	EGY	Hossam Hassan	5	selecciones/EGY.png	2025-12-13 02:34:13	2025-12-13 02:34:13
124	Selección de fútbol de Eritrea	Eritrea	ERI	Yohannes Woldegebriel	5	selecciones/ERI.png	2025-12-13 02:34:13	2025-12-13 02:34:13
125	Selección de fútbol de Etiopía	Etiopía	ETH	Mesay Teferi	5	selecciones/ETH.png	2025-12-13 02:34:13	2025-12-13 02:34:13
126	Selección de fútbol de Gabón	Gabón	GAB	Thierry Mouyouma	5	selecciones/GAB.png	2025-12-13 02:34:13	2025-12-13 02:34:13
127	Selección de fútbol de Gambia	Gambia	GAM	Tom Saintfiet	5	selecciones/GAM.png	2025-12-13 02:34:13	2025-12-13 02:34:13
128	Selección de fútbol de Ghana	Ghana	GHA	Otto Addo	5	selecciones/GHA.png	2025-12-13 02:34:13	2025-12-13 02:34:13
129	Selección de fútbol de Guinea	Guinea	GUI	Kaba Diawara	5	selecciones/GUI.png	2025-12-13 02:34:13	2025-12-13 02:34:13
130	Selección de fútbol de Guinea-Bisáu	Guinea-Bisáu	GNB	Baciro Candé	5	selecciones/GNB.png	2025-12-13 02:34:13	2025-12-13 02:34:13
131	Selección de fútbol de Guinea Ecuatorial	Guinea Ecuatorial	EQG	Juan Micha	5	selecciones/EQG.png	2025-12-13 02:34:13	2025-12-13 02:34:13
17	Selección de fútbol de Ecuador	Ecuador	ECU	Félix Sánchez Bas	4	selecciones/jRPj66cPsXOG0aZATvEmrAtGfuVfAfBpX9pQA3Sv.png	2025-12-13 01:34:28	2025-12-13 07:01:55
18	Selección de fútbol de Paraguay	Paraguay	PAR	Daniel Garnero	4	selecciones/zNM2gFkuuIdVjMB6JOK1qSoJLoT8UFoiRMIgo50W.png	2025-12-13 01:34:28	2025-12-13 07:04:38
20	Selección de fútbol de Venezuela	Venezuela	VEN	Fernando Batista	4	selecciones/S069ucAThHzx3R7rmtAhOPnOCxrUJ5a0eckYPBh1.png	2025-12-13 01:34:28	2025-12-13 07:08:59
160	Selección de fútbol de Zambia	Zambia	ZAM	Avram Grant	5	selecciones/ZAM.png	2025-12-13 02:34:13	2025-12-13 02:34:13
161	Selección de fútbol de Zimbabue	Zimbabue	ZIM	Baltemar Brito	5	selecciones/ZIM.png	2025-12-13 02:34:13	2025-12-13 02:34:13
19	Selección de fútbol de Perú	Perú	PER	Jorge Fossati	4	selecciones/pOnJKttG8rYbXZlcSRlOwblhMTklwuRcwwzmJAcs.png	2025-12-13 01:34:28	2025-12-13 07:04:59
215	Selección de fútbol de Dominica	Dominica	DMA	Rajesh Latchoo	7	selecciones/DMA.png	2025-12-13 03:32:59	2025-12-13 03:32:59
216	Selección de fútbol de El Salvador	El Salvador	SLV	Hernán Darío Gómez	7	selecciones/SLV.png	2025-12-13 03:32:59	2025-12-13 03:32:59
217	Selección de fútbol de Estados Unidos	Estados Unidos	USA	Gregg Berhalter	7	selecciones/USA.png	2025-12-13 03:32:59	2025-12-13 03:32:59
218	Selección de fútbol de Granada	Granada	GRN	Anthony Modeste	7	selecciones/GRN.png	2025-12-13 03:32:59	2025-12-13 03:32:59
219	Selección de fútbol de Guatemala	Guatemala	GUA	Luis Fernando Tena	7	selecciones/GUA.png	2025-12-13 03:32:59	2025-12-13 03:32:59
220	Selección de fútbol de Guyana	Guyana	GUY	Wayne Dover	7	selecciones/GUY.png	2025-12-13 03:32:59	2025-12-13 03:32:59
221	Selección de fútbol de Haití	Haití	HAI	Gabriel Pellegrino	7	selecciones/HAI.png	2025-12-13 03:32:59	2025-12-13 03:32:59
222	Selección de fútbol de Honduras	Honduras	HON	Reinaldo Rueda	7	selecciones/HON.png	2025-12-13 03:32:59	2025-12-13 03:32:59
223	Selección de fútbol de Islas Caimán	Islas Caimán	CAY	Darryl McMahon	7	selecciones/CAY.png	2025-12-13 03:32:59	2025-12-13 03:32:59
224	Selección de fútbol de Islas Turcas y Caicos	Islas Turcas y Caicos	TCA	Michael Salomon	7	selecciones/TCA.png	2025-12-13 03:32:59	2025-12-13 03:32:59
225	Selección de fútbol de Islas Vírgenes Británicas	Islas Vírgenes Británicas	VGB	Chris Kiwomya	7	selecciones/VGB.png	2025-12-13 03:32:59	2025-12-13 03:32:59
226	Selección de fútbol de Islas Vírgenes de EE.UU.	Islas Vírgenes de EE.UU.	VIR	Keith Griffith	7	selecciones/VIR.png	2025-12-13 03:32:59	2025-12-13 03:32:59
227	Selección de fútbol de Jamaica	Jamaica	JAM	Heimir Hallgrímsson	7	selecciones/JAM.png	2025-12-13 03:32:59	2025-12-13 03:32:59
228	Selección de fútbol de México	México	MEX	Jaime Lozano	7	selecciones/MEX.png	2025-12-13 03:32:59	2025-12-13 03:32:59
229	Selección de fútbol de Montserrat	Montserrat	MSR	Anthony Modeste	7	selecciones/MSR.png	2025-12-13 03:32:59	2025-12-13 03:32:59
230	Selección de fútbol de Nicaragua	Nicaragua	NCA	Marco Antonio Figueroa	7	selecciones/NCA.png	2025-12-13 03:32:59	2025-12-13 03:32:59
231	Selección de fútbol de Panamá	Panamá	PAN	Thomas Christiansen	7	selecciones/PAN.png	2025-12-13 03:32:59	2025-12-13 03:32:59
232	Selección de fútbol de Puerto Rico	Puerto Rico	PUR	Charlie Trout	7	selecciones/PUR.png	2025-12-13 03:32:59	2025-12-13 03:32:59
233	Selección de fútbol de República Dominicana	República Dominicana	DOM	Marcelo Neveleff	7	selecciones/DOM.png	2025-12-13 03:32:59	2025-12-13 03:32:59
234	Selección de fútbol de San Cristóbal y Nieves	San Cristóbal y Nieves	SKN	Atiba Harris	7	selecciones/SKN.png	2025-12-13 03:32:59	2025-12-13 03:32:59
235	Selección de fútbol de San Vicente y las Granadinas	San Vicente y las Granadinas	VIN	Ezra Hendrickson	7	selecciones/VIN.png	2025-12-13 03:32:59	2025-12-13 03:32:59
236	Selección de fútbol de Santa Lucía	Santa Lucía	LCA	Stern John	7	selecciones/LCA.png	2025-12-13 03:32:59	2025-12-13 03:32:59
237	Selección de fútbol de Surinam	Surinam	SUR	Stanley Menzo	7	selecciones/SUR.png	2025-12-13 03:32:59	2025-12-13 03:32:59
238	Selección de fútbol de Trinidad y Tobago	Trinidad y Tobago	TRI	Angus Eve	7	selecciones/TRI.png	2025-12-13 03:32:59	2025-12-13 03:32:59
162	Selección de fútbol de Afganistán	Afganistán	AFG	Ashley Westwood	6	selecciones/AFG.png	2025-12-13 03:14:17	2025-12-13 03:14:17
163	Selección de fútbol de Arabia Saudita	Arabia Saudita	KSA	Roberto Mancini	6	selecciones/KSA.png	2025-12-13 03:14:17	2025-12-13 03:14:17
164	Selección de fútbol de Australia	Australia	AUS	Graham Arnold	6	selecciones/AUS.png	2025-12-13 03:14:17	2025-12-13 03:14:17
165	Selección de fútbol de Baréin	Baréin	BHR	Juan Antonio Pizzi	6	selecciones/BHR.png	2025-12-13 03:14:17	2025-12-13 03:14:17
166	Selección de fútbol de Bangladés	Bangladés	BAN	Javier Cabrera	6	selecciones/BAN.png	2025-12-13 03:14:17	2025-12-13 03:14:17
167	Selección de fútbol de Brunéi	Brunéi	BRU	Mario Rivera	6	selecciones/BRU.png	2025-12-13 03:14:17	2025-12-13 03:14:17
168	Selección de fútbol de Camboya	Camboya	CAM	Keisuke Honda	6	selecciones/CAM.png	2025-12-13 03:14:17	2025-12-13 03:14:17
169	Selección de fútbol de Catar	Catar	QAT	Tintín Márquez	6	selecciones/QAT.png	2025-12-13 03:14:17	2025-12-13 03:14:17
170	Selección de fútbol de China	China	CHN	Branko Ivanković	6	selecciones/CHN.png	2025-12-13 03:14:17	2025-12-13 03:14:17
171	Selección de fútbol de Corea del Norte	Corea del Norte	PRK	Yun Jong-su	6	selecciones/PRK.png	2025-12-13 03:14:17	2025-12-13 03:14:17
172	Selección de fútbol de Corea del Sur	Corea del Sur	KOR	Jürgen Klinsmann	6	selecciones/KOR.png	2025-12-13 03:14:17	2025-12-13 03:14:17
173	Selección de fútbol de Emiratos Árabes Unidos	Emiratos Árabes Unidos	UAE	Paulo Bento	6	selecciones/UAE.png	2025-12-13 03:14:17	2025-12-13 03:14:17
174	Selección de fútbol de Filipinas	Filipinas	PHI	Tom Saintfiet	6	selecciones/PHI.png	2025-12-13 03:14:17	2025-12-13 03:14:17
175	Selección de fútbol de Hong Kong	Hong Kong	HKG	Jorn Andersen	6	selecciones/HKG.png	2025-12-13 03:14:17	2025-12-13 03:14:17
176	Selección de fútbol de India	India	IND	Igor Štimac	6	selecciones/IND.png	2025-12-13 03:14:17	2025-12-13 03:14:17
177	Selección de fútbol de Indonesia	Indonesia	IDN	Shin Tae-yong	6	selecciones/IDN.png	2025-12-13 03:14:17	2025-12-13 03:14:17
178	Selección de fútbol de Irak	Irak	IRQ	Jesús Casas	6	selecciones/IRQ.png	2025-12-13 03:14:17	2025-12-13 03:14:17
179	Selección de fútbol de Irán	Irán	IRN	Amir Ghalenoei	6	selecciones/IRN.png	2025-12-13 03:14:17	2025-12-13 03:14:17
180	Selección de fútbol de Japón	Japón	JPN	Hajime Moriyasu	6	selecciones/JPN.png	2025-12-13 03:14:17	2025-12-13 03:14:17
181	Selección de fútbol de Jordania	Jordania	JOR	Hussein Ammouta	6	selecciones/JOR.png	2025-12-13 03:14:17	2025-12-13 03:14:17
182	Selección de fútbol de Kuwait	Kuwait	KUW	Rui Bento	6	selecciones/KUW.png	2025-12-13 03:14:17	2025-12-13 03:14:17
183	Selección de fútbol de Kirguistán	Kirguistán	KGZ	Stefan Tarković	6	selecciones/KGZ.png	2025-12-13 03:14:17	2025-12-13 03:14:17
184	Selección de fútbol de Laos	Laos	LAO	Ha Hyeok-jun	6	selecciones/LAO.png	2025-12-13 03:14:17	2025-12-13 03:14:17
185	Selección de fútbol de Líbano	Líbano	LBN	Miodrag Radulović	6	selecciones/LBN.png	2025-12-13 03:14:17	2025-12-13 03:14:17
186	Selección de fútbol de Malasia	Malasia	MAS	Kim Pan-gon	6	selecciones/MAS.png	2025-12-13 03:14:17	2025-12-13 03:14:17
187	Selección de fútbol de Maldivas	Maldivas	MDV	Ali Suzain	6	selecciones/MDV.png	2025-12-13 03:14:17	2025-12-13 03:14:17
188	Selección de fútbol de Mongolia	Mongolia	MNG	Ichiro Otsuka	6	selecciones/MNG.png	2025-12-13 03:14:17	2025-12-13 03:14:17
189	Selección de fútbol de Myanmar	Myanmar	MYA	Michael Feichtenbeiner	6	selecciones/MYA.png	2025-12-13 03:14:17	2025-12-13 03:14:17
190	Selección de fútbol de Nepal	Nepal	NEP	Vincenzo Alberto Annese	6	selecciones/NEP.png	2025-12-13 03:14:17	2025-12-13 03:14:17
191	Selección de fútbol de Omán	Omán	OMA	Jaroslav Šilhavý	6	selecciones/OMA.png	2025-12-13 03:14:17	2025-12-13 03:14:17
192	Selección de fútbol de Pakistán	Pakistán	PAK	Stephen Constantine	6	selecciones/PAK.png	2025-12-13 03:14:17	2025-12-13 03:14:17
193	Selección de fútbol de Palestina	Palestina	PLE	Makram Daboub	6	selecciones/PLE.png	2025-12-13 03:14:17	2025-12-13 03:14:17
194	Selección de fútbol de Singapur	Singapur	SIN	Tsuneyasu Miyamoto	6	selecciones/SIN.png	2025-12-13 03:14:17	2025-12-13 03:14:17
195	Selección de fútbol de Siria	Siria	SYR	Héctor Cúper	6	selecciones/SYR.png	2025-12-13 03:14:17	2025-12-13 03:14:17
196	Selección de fútbol de Sri Lanka	Sri Lanka	SRI	Andy Morrison	6	selecciones/SRI.png	2025-12-13 03:14:17	2025-12-13 03:14:17
197	Selección de fútbol de Tailandia	Tailandia	THA	Masatada Ishii	6	selecciones/THA.png	2025-12-13 03:14:17	2025-12-13 03:14:17
198	Selección de fútbol de Tayikistán	Tayikistán	TJK	Petar Šegrt	6	selecciones/TJK.png	2025-12-13 03:14:17	2025-12-13 03:14:17
199	Selección de fútbol de Timor Oriental	Timor Oriental	TLS	Simón Elissetche	6	selecciones/TLS.png	2025-12-13 03:14:17	2025-12-13 03:14:17
200	Selección de fútbol de Turkmenistán	Turkmenistán	TKM	Mergen Orazov	6	selecciones/TKM.png	2025-12-13 03:14:17	2025-12-13 03:14:17
201	Selección de fútbol de Uzbekistán	Uzbekistán	UZB	Srečko Katanec	6	selecciones/UZB.png	2025-12-13 03:14:17	2025-12-13 03:14:17
202	Selección de fútbol de Vietnam	Vietnam	VIE	Philippe Troussier	6	selecciones/VIE.png	2025-12-13 03:14:17	2025-12-13 03:14:17
203	Selección de fútbol de Yemen	Yemen	YEM	Noureddine Ould Ali	6	selecciones/YEM.png	2025-12-13 03:14:17	2025-12-13 03:14:17
239	Selección de fútbol de Fiyi	Fiyi	FIJ	Rob Sherman	8	selecciones/FIJ.png	2025-12-13 03:53:58	2025-12-13 03:53:58
240	Selección de fútbol de Islas Cook	Islas Cook	COK	Alex Randle	8	selecciones/COK.png	2025-12-13 03:53:58	2025-12-13 03:53:58
241	Selección de fútbol de Islas Salomón	Islas Salomón	SOL	Felipe Vega-Arango	8	selecciones/SOL.png	2025-12-13 03:53:58	2025-12-13 03:53:58
242	Selección de fútbol de Nueva Caledonia	Nueva Caledonia	NCL	Thierry Sardo	8	selecciones/NCL.png	2025-12-13 03:53:58	2025-12-13 03:53:58
243	Selección de fútbol de Nueva Zelanda	Nueva Zelanda	NZL	Darren Bazeley	8	selecciones/NZL.png	2025-12-13 03:53:58	2025-12-13 03:53:58
244	Selección de fútbol de Papúa Nueva Guinea	Papúa Nueva Guinea	PNG	Frank Farina	8	selecciones/PNG.png	2025-12-13 03:53:58	2025-12-13 03:53:58
245	Selección de fútbol de Samoa	Samoa	SAM	Rudi Krug	8	selecciones/SAM.png	2025-12-13 03:53:58	2025-12-13 03:53:58
246	Selección de fútbol de Samoa Americana	Samoa Americana	ASA	Brian Tafuna	8	selecciones/ASA.png	2025-12-13 03:53:58	2025-12-13 03:53:58
247	Selección de fútbol de Tahití	Tahití	TAH	Samuel Garcia	8	selecciones/TAH.png	2025-12-13 03:53:58	2025-12-13 03:53:58
248	Selección de fútbol de Tonga	Tonga	TGA	Tevita Manumua	8	selecciones/TGA.png	2025-12-13 03:53:58	2025-12-13 03:53:58
249	Selección de fútbol de Vanuatu	Vanuatu	VAN	Rob Sherman	8	selecciones/VAN.png	2025-12-13 03:53:58	2025-12-13 03:53:58
\.


--
-- TOC entry 5265 (class 0 OID 66128)
-- Dependencies: 253
-- Data for Name: tactica_jugador; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.tactica_jugador (id, tactica_id, jugador_id, posicion, created_at, updated_at) FROM stdin;
\.


--
-- TOC entry 5263 (class 0 OID 66114)
-- Dependencies: 251
-- Data for Name: tacticas_predefinidas; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.tacticas_predefinidas (id, nombre, descripcion, formacion, estilo, creada_por, created_at, updated_at, posiciones, user_id, linea_defensiva, estilo_ofensivo_id, estilo_defensivo_id, equipo_id, alineacion_id) FROM stdin;
25	Futbol Total	Futbol ofensivo, posesivo y presión alta	\N	\N	7	2025-12-04 16:39:43	2025-12-04 16:39:43	"[{\\"x\\":11.25,\\"y\\":19.8684,\\"tipo_jugador_id\\":7,\\"jugador_id\\":11,\\"nombre\\":\\"Raphinha\\"},{\\"x\\":45.3571,\\"y\\":8.94737,\\"tipo_jugador_id\\":2,\\"jugador_id\\":1,\\"nombre\\":\\"Robert\\"},{\\"x\\":81.25,\\"y\\":20,\\"tipo_jugador_id\\":4,\\"jugador_id\\":10,\\"nombre\\":\\"Lamine\\"},{\\"x\\":64.1071,\\"y\\":46.1842,\\"tipo_jugador_id\\":8,\\"jugador_id\\":7,\\"nombre\\":\\"Frenkie\\"},{\\"x\\":31.25,\\"y\\":46.0526,\\"tipo_jugador_id\\":8,\\"jugador_id\\":8,\\"nombre\\":\\"Pedri\\"},{\\"x\\":45.7143,\\"y\\":35.7895,\\"tipo_jugador_id\\":9,\\"jugador_id\\":9,\\"nombre\\":\\"Fermin\\"},{\\"x\\":6.42857,\\"y\\":62.7632,\\"tipo_jugador_id\\":5,\\"jugador_id\\":6,\\"nombre\\":\\"Alejandro\\"},{\\"x\\":33.0357,\\"y\\":72.8947,\\"tipo_jugador_id\\":3,\\"jugador_id\\":2,\\"nombre\\":\\"Pau\\"},{\\"x\\":63.9286,\\"y\\":72.6316,\\"tipo_jugador_id\\":3,\\"jugador_id\\":4,\\"nombre\\":\\"Eric\\"},{\\"x\\":88.0357,\\"y\\":62.3684,\\"tipo_jugador_id\\":6,\\"jugador_id\\":5,\\"nombre\\":\\"Jules\\"},{\\"x\\":48.2143,\\"y\\":92.2368,\\"tipo_jugador_id\\":12,\\"jugador_id\\":14,\\"nombre\\":\\"Marc-Andr\\u00e9\\"}]"	7	5	2	1	3	9
31	futbol de Yuri	riko esta	\N	\N	7	2026-02-20 21:47:17	2026-02-20 21:47:17	"[{\\"x\\":11.25,\\"y\\":19.8684,\\"tipo_jugador_id\\":7,\\"jugador_id\\":11,\\"nombre\\":\\"Raphinha\\"},{\\"x\\":45.3571,\\"y\\":8.94737,\\"tipo_jugador_id\\":2,\\"jugador_id\\":111,\\"nombre\\":\\"Pau\\"},{\\"x\\":81.25,\\"y\\":20,\\"tipo_jugador_id\\":4,\\"jugador_id\\":10,\\"nombre\\":\\"Lamine\\"},{\\"x\\":64.1071,\\"y\\":46.1842,\\"tipo_jugador_id\\":8,\\"jugador_id\\":7,\\"nombre\\":\\"Frenkie\\"},{\\"x\\":31.25,\\"y\\":46.0526,\\"tipo_jugador_id\\":8,\\"jugador_id\\":8,\\"nombre\\":\\"Pedri\\"},{\\"x\\":45.7143,\\"y\\":35.7895,\\"tipo_jugador_id\\":9,\\"jugador_id\\":109,\\"nombre\\":\\"Pablo\\"},{\\"x\\":6.42857,\\"y\\":62.7632,\\"tipo_jugador_id\\":5,\\"jugador_id\\":6,\\"nombre\\":\\"Alejandro\\"},{\\"x\\":33.0357,\\"y\\":72.8947,\\"tipo_jugador_id\\":3,\\"jugador_id\\":2,\\"nombre\\":\\"Pau\\"},{\\"x\\":63.9286,\\"y\\":72.6316,\\"tipo_jugador_id\\":3,\\"jugador_id\\":4,\\"nombre\\":\\"Eric\\"},{\\"x\\":88.0357,\\"y\\":62.3684,\\"tipo_jugador_id\\":6,\\"jugador_id\\":5,\\"nombre\\":\\"Jules\\"},{\\"x\\":48.2143,\\"y\\":92.2368,\\"tipo_jugador_id\\":12,\\"jugador_id\\":107,\\"nombre\\":\\"I\\u00f1aki\\"}]"	7	5	2	1	3	9
28	Tactica predeterminada del Fc Barcelona	\N	\N	\N	7	2025-12-14 08:32:04	2025-12-14 08:32:04	"[{\\"x\\":11.25,\\"y\\":19.8684,\\"tipo_jugador_id\\":7,\\"jugador_id\\":11,\\"nombre\\":\\"Raphinha\\"},{\\"x\\":45.3571,\\"y\\":8.94737,\\"tipo_jugador_id\\":2,\\"jugador_id\\":111,\\"nombre\\":\\"Pau\\"},{\\"x\\":81.25,\\"y\\":20,\\"tipo_jugador_id\\":4,\\"jugador_id\\":10,\\"nombre\\":\\"Lamine\\"},{\\"x\\":64.1071,\\"y\\":46.1842,\\"tipo_jugador_id\\":8,\\"jugador_id\\":7,\\"nombre\\":\\"Frenkie\\"},{\\"x\\":31.25,\\"y\\":46.0526,\\"tipo_jugador_id\\":8,\\"jugador_id\\":8,\\"nombre\\":\\"Pedri\\"},{\\"x\\":45.7143,\\"y\\":35.7895,\\"tipo_jugador_id\\":9,\\"jugador_id\\":112,\\"nombre\\":\\"Dani\\"},{\\"x\\":6.42857,\\"y\\":62.7632,\\"tipo_jugador_id\\":5,\\"jugador_id\\":6,\\"nombre\\":\\"Alejandro\\"},{\\"x\\":33.0357,\\"y\\":72.8947,\\"tipo_jugador_id\\":3,\\"jugador_id\\":2,\\"nombre\\":\\"Pau\\"},{\\"x\\":63.9286,\\"y\\":72.6316,\\"tipo_jugador_id\\":3,\\"jugador_id\\":4,\\"nombre\\":\\"Eric\\"},{\\"x\\":88.0357,\\"y\\":62.3684,\\"tipo_jugador_id\\":6,\\"jugador_id\\":5,\\"nombre\\":\\"Jules\\"},{\\"x\\":48.2143,\\"y\\":92.2368,\\"tipo_jugador_id\\":12,\\"jugador_id\\":15,\\"nombre\\":\\"Wojciech\\"}]"	7	5	2	1	3	9
29	La Caipirihna	Linea muy agresiva, 3-5-2	\N	\N	7	2025-12-15 22:36:05	2025-12-15 22:36:05	"[{\\"x\\":37.6722,\\"y\\":20.7848,\\"tipo_jugador_id\\":2,\\"jugador_id\\":105,\\"nombre\\":\\"Abd\\u00f3n\\"},{\\"x\\":63.75,\\"y\\":20.9211,\\"tipo_jugador_id\\":2,\\"jugador_id\\":104,\\"nombre\\":\\"Cyle\\"},{\\"x\\":46.25,\\"y\\":51.1842,\\"tipo_jugador_id\\":8,\\"jugador_id\\":93,\\"nombre\\":\\"Sam\\u00fa\\"},{\\"x\\":65,\\"y\\":44.7368,\\"tipo_jugador_id\\":10,\\"jugador_id\\":86,\\"nombre\\":\\"Antonio\\"},{\\"x\\":26.9643,\\"y\\":44.7368,\\"tipo_jugador_id\\":11,\\"jugador_id\\":87,\\"nombre\\":\\"David\\"},{\\"x\\":4.03571,\\"y\\":40.8158,\\"tipo_jugador_id\\":5,\\"jugador_id\\":89,\\"nombre\\":\\"Johan\\"},{\\"x\\":88.75,\\"y\\":39.8684,\\"tipo_jugador_id\\":6,\\"jugador_id\\":92,\\"nombre\\":\\"Mateu\\"},{\\"x\\":46.25,\\"y\\":92.8947,\\"tipo_jugador_id\\":12,\\"jugador_id\\":80,\\"nombre\\":\\"Dominik\\"},{\\"x\\":28.3929,\\"y\\":76.8421,\\"tipo_jugador_id\\":3,\\"jugador_id\\":84,\\"nombre\\":\\"Jos\\u00e9\\"},{\\"x\\":46.25,\\"y\\":77.1053,\\"tipo_jugador_id\\":3,\\"jugador_id\\":83,\\"nombre\\":\\"Martin\\"},{\\"x\\":65.8929,\\"y\\":76.9737,\\"tipo_jugador_id\\":3,\\"jugador_id\\":88,\\"nombre\\":\\"Sebas\\"}]"	7	5	3	1	29	11
30	11 ideall	Buena alineacion	\N	\N	7	2026-01-30 23:42:26	2026-01-30 23:42:26	"[{\\"x\\":11.25,\\"y\\":19.8684,\\"tipo_jugador_id\\":7,\\"jugador_id\\":11,\\"nombre\\":\\"Raphinha\\"},{\\"x\\":45.3571,\\"y\\":8.94737,\\"tipo_jugador_id\\":2,\\"jugador_id\\":111,\\"nombre\\":\\"Pau\\"},{\\"x\\":81.25,\\"y\\":20,\\"tipo_jugador_id\\":4,\\"jugador_id\\":10,\\"nombre\\":\\"Lamine\\"},{\\"x\\":64.1071,\\"y\\":46.1842,\\"tipo_jugador_id\\":8,\\"jugador_id\\":7,\\"nombre\\":\\"Frenkie\\"},{\\"x\\":31.25,\\"y\\":46.0526,\\"tipo_jugador_id\\":8,\\"jugador_id\\":8,\\"nombre\\":\\"Pedri\\"},{\\"x\\":45.7143,\\"y\\":35.7895,\\"tipo_jugador_id\\":9,\\"jugador_id\\":9,\\"nombre\\":\\"Fermin\\"},{\\"x\\":6.42857,\\"y\\":62.7632,\\"tipo_jugador_id\\":5,\\"jugador_id\\":6,\\"nombre\\":\\"Alejandro\\"},{\\"x\\":33.0357,\\"y\\":72.8947,\\"tipo_jugador_id\\":3,\\"jugador_id\\":2,\\"nombre\\":\\"Pau\\"},{\\"x\\":63.9286,\\"y\\":72.6316,\\"tipo_jugador_id\\":3,\\"jugador_id\\":4,\\"nombre\\":\\"Eric\\"},{\\"x\\":88.0357,\\"y\\":62.3684,\\"tipo_jugador_id\\":6,\\"jugador_id\\":5,\\"nombre\\":\\"Jules\\"},{\\"x\\":48.2143,\\"y\\":92.2368,\\"tipo_jugador_id\\":12,\\"jugador_id\\":107,\\"nombre\\":\\"I\\u00f1aki\\"}]"	7	3	3	4	3	9
\.


--
-- TOC entry 5267 (class 0 OID 90450)
-- Dependencies: 255
-- Data for Name: tipos_estadisticas; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.tipos_estadisticas (id, nombre, tipo, unidad, descripcion, created_at, updated_at) FROM stdin;
3	Faltas cometidas	simple	\N	Faltas cometidas durante todo el partido	2025-11-10 20:37:20	2025-11-11 07:11:54
2	Tiros al arco	simple	\N	Tiros realizados hacia el arco	2025-11-10 05:21:03	2025-11-11 07:12:24
4	Tiros totales	simple	\N	Tiros totales durante todo el partido	2025-11-11 07:13:17	2025-11-11 07:13:17
5	Goles marcados	simple	\N	Goles marcados en todo el partido	2025-11-12 06:04:17	2025-11-12 06:04:30
1	Pases completados	proporcion	\N	Pases Completados en todo el partido	2025-11-10 05:20:31	2025-11-12 06:04:38
6	Asistencias	simple	\N	Asistencias durante todo el partido	2025-11-12 06:06:37	2025-11-12 06:06:52
7	Km recorridos	simple	km	Km recorridos durante todo el partido	2025-11-12 06:07:54	2025-11-12 06:07:54
\.


--
-- TOC entry 5259 (class 0 OID 65889)
-- Dependencies: 247
-- Data for Name: tipos_jugadores; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.tipos_jugadores (id, nombre, created_at, updated_at) FROM stdin;
3	Defensa Central	2025-10-21 04:34:18	2025-10-21 04:34:29
2	Delantero Centro	2025-10-20 04:30:16	2025-10-21 04:34:58
5	Lateral Izquierdo	2025-10-21 04:35:28	2025-10-21 04:35:28
4	Extremo Derecho	2025-10-21 04:35:06	2025-10-21 04:35:41
6	Lateral Derecho	2025-10-21 04:35:56	2025-10-21 04:35:56
7	Extremo Izquierdo	2025-10-21 04:36:15	2025-10-21 04:36:15
8	Medio Campo Defensivo	2025-10-21 04:36:29	2025-10-21 04:36:29
9	Media Punta	2025-10-21 04:36:52	2025-10-21 04:36:52
10	Interior Derecho	2025-10-21 04:37:05	2025-10-21 04:37:05
11	Interior Inzquierdo	2025-10-21 04:37:17	2025-10-21 04:37:17
12	Portero	2025-10-21 04:37:27	2025-11-13 06:20:52
\.


--
-- TOC entry 5232 (class 0 OID 49163)
-- Dependencies: 220
-- Data for Name: users; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, role_id, team_name) FROM stdin;
7	Daner	daner@gmail.com	\N	$2y$12$M4B27DdS4q69LU86Irh3yu2qgYeWx0fTsvAYq92x/3/qrOc510a3m	MGiLObKM1AG4W9gQuy1V0OYEdgRnpgtwP2ReQtI0rlj4zLdBNVZxbJ2icYG6	2025-09-24 04:59:50	2025-09-24 04:59:50	1	\N
13	Hansi Flick	hansi@gmail.com	\N	$2y$12$6AGB5WAZhnnd6.mQgVovzuBqyC1J3MC5L5zCVwUbCQpPmHgTHaw5i	\N	2025-12-14 15:28:33	2025-12-14 15:28:33	2	FC Barcelona
14	Pedro	pedro@gmail.com	\N	$2y$12$5LJsZWdOYiqSw/Mr3aJRQunFpZsxCLtDgS0AiDESRq96Xx38sCzsC	\N	2025-12-14 16:22:22	2025-12-14 16:22:22	3	\N
\.


--
-- TOC entry 5337 (class 0 OID 0)
-- Dependencies: 244
-- Name: alineaciones_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.alineaciones_id_seq', 13, true);


--
-- TOC entry 5338 (class 0 OID 0)
-- Dependencies: 232
-- Name: analisis_tacticos_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.analisis_tacticos_id_seq', 1, false);


--
-- TOC entry 5339 (class 0 OID 0)
-- Dependencies: 242
-- Name: comparaciones_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.comparaciones_id_seq', 1, false);


--
-- TOC entry 5340 (class 0 OID 0)
-- Dependencies: 280
-- Name: competicion_equipo_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.competicion_equipo_id_seq', 46, true);


--
-- TOC entry 5341 (class 0 OID 0)
-- Dependencies: 270
-- Name: competiciones_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.competiciones_id_seq', 15, true);


--
-- TOC entry 5342 (class 0 OID 0)
-- Dependencies: 278
-- Name: confederaciones_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.confederaciones_id_seq', 8, true);


--
-- TOC entry 5343 (class 0 OID 0)
-- Dependencies: 276
-- Name: divisiones_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.divisiones_id_seq', 3, true);


--
-- TOC entry 5344 (class 0 OID 0)
-- Dependencies: 258
-- Name: equipos_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.equipos_id_seq', 53, true);


--
-- TOC entry 5345 (class 0 OID 0)
-- Dependencies: 284
-- Name: estadios_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.estadios_id_seq', 21, true);


--
-- TOC entry 5346 (class 0 OID 0)
-- Dependencies: 256
-- Name: estadisticas_jugador_partido_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.estadisticas_jugador_partido_id_seq', 34, true);


--
-- TOC entry 5347 (class 0 OID 0)
-- Dependencies: 262
-- Name: estilos_defensivos_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.estilos_defensivos_id_seq', 4, true);


--
-- TOC entry 5348 (class 0 OID 0)
-- Dependencies: 260
-- Name: estilos_ofensivos_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.estilos_ofensivos_id_seq', 4, true);


--
-- TOC entry 5349 (class 0 OID 0)
-- Dependencies: 222
-- Name: failed_jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.failed_jobs_id_seq', 1, false);


--
-- TOC entry 5350 (class 0 OID 0)
-- Dependencies: 274
-- Name: federaciones_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.federaciones_id_seq', 6, true);


--
-- TOC entry 5351 (class 0 OID 0)
-- Dependencies: 240
-- Name: foro_comentarios_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.foro_comentarios_id_seq', 1, false);


--
-- TOC entry 5352 (class 0 OID 0)
-- Dependencies: 238
-- Name: foro_posts_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.foro_posts_id_seq', 1, false);


--
-- TOC entry 5353 (class 0 OID 0)
-- Dependencies: 236
-- Name: historial_enfrentamientos_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.historial_enfrentamientos_id_seq', 1, false);


--
-- TOC entry 5354 (class 0 OID 0)
-- Dependencies: 266
-- Name: instrucciones_individuales_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.instrucciones_individuales_id_seq', 1, false);


--
-- TOC entry 5355 (class 0 OID 0)
-- Dependencies: 268
-- Name: instrucciones_portero_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.instrucciones_portero_id_seq', 1, false);


--
-- TOC entry 5356 (class 0 OID 0)
-- Dependencies: 248
-- Name: jugadores_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.jugadores_id_seq', 145, true);


--
-- TOC entry 5357 (class 0 OID 0)
-- Dependencies: 217
-- Name: migrations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.migrations_id_seq', 58, true);


--
-- TOC entry 5358 (class 0 OID 0)
-- Dependencies: 272
-- Name: partidos_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.partidos_id_seq', 27, true);


--
-- TOC entry 5359 (class 0 OID 0)
-- Dependencies: 228
-- Name: permisos_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.permisos_id_seq', 1, false);


--
-- TOC entry 5360 (class 0 OID 0)
-- Dependencies: 224
-- Name: personal_access_tokens_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.personal_access_tokens_id_seq', 1, false);


--
-- TOC entry 5361 (class 0 OID 0)
-- Dependencies: 234
-- Name: rivales_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.rivales_id_seq', 1, false);


--
-- TOC entry 5362 (class 0 OID 0)
-- Dependencies: 230
-- Name: role_permiso_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.role_permiso_id_seq', 1, false);


--
-- TOC entry 5363 (class 0 OID 0)
-- Dependencies: 264
-- Name: roles_balon_parado_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.roles_balon_parado_id_seq', 88, true);


--
-- TOC entry 5364 (class 0 OID 0)
-- Dependencies: 226
-- Name: roles_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.roles_id_seq', 1, false);


--
-- TOC entry 5365 (class 0 OID 0)
-- Dependencies: 282
-- Name: selecciones_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.selecciones_id_seq', 249, true);


--
-- TOC entry 5366 (class 0 OID 0)
-- Dependencies: 252
-- Name: tactica_jugador_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.tactica_jugador_id_seq', 1, false);


--
-- TOC entry 5367 (class 0 OID 0)
-- Dependencies: 250
-- Name: tacticas_predefinidas_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.tacticas_predefinidas_id_seq', 31, true);


--
-- TOC entry 5368 (class 0 OID 0)
-- Dependencies: 254
-- Name: tipos_estadisticas_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.tipos_estadisticas_id_seq', 7, true);


--
-- TOC entry 5369 (class 0 OID 0)
-- Dependencies: 246
-- Name: tipos_jugadores_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.tipos_jugadores_id_seq', 12, true);


--
-- TOC entry 5370 (class 0 OID 0)
-- Dependencies: 219
-- Name: users_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.users_id_seq', 14, true);


--
-- TOC entry 4996 (class 2606 OID 65882)
-- Name: alineaciones alineaciones_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.alineaciones
    ADD CONSTRAINT alineaciones_pkey PRIMARY KEY (id);


--
-- TOC entry 4984 (class 2606 OID 49253)
-- Name: analisis_tacticos analisis_tacticos_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.analisis_tacticos
    ADD CONSTRAINT analisis_tacticos_pkey PRIMARY KEY (id);


--
-- TOC entry 4994 (class 2606 OID 49337)
-- Name: comparaciones comparaciones_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.comparaciones
    ADD CONSTRAINT comparaciones_pkey PRIMARY KEY (id);


--
-- TOC entry 5034 (class 2606 OID 139892)
-- Name: competicion_equipo competicion_equipo_competicion_id_equipo_id_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.competicion_equipo
    ADD CONSTRAINT competicion_equipo_competicion_id_equipo_id_unique UNIQUE (competicion_id, equipo_id);


--
-- TOC entry 5036 (class 2606 OID 139880)
-- Name: competicion_equipo competicion_equipo_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.competicion_equipo
    ADD CONSTRAINT competicion_equipo_pkey PRIMARY KEY (id);


--
-- TOC entry 5024 (class 2606 OID 123429)
-- Name: competiciones competiciones_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.competiciones
    ADD CONSTRAINT competiciones_pkey PRIMARY KEY (id);


--
-- TOC entry 5032 (class 2606 OID 139858)
-- Name: confederaciones confederaciones_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.confederaciones
    ADD CONSTRAINT confederaciones_pkey PRIMARY KEY (id);


--
-- TOC entry 5030 (class 2606 OID 139827)
-- Name: divisiones divisiones_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.divisiones
    ADD CONSTRAINT divisiones_pkey PRIMARY KEY (id);


--
-- TOC entry 5012 (class 2606 OID 107045)
-- Name: equipos equipos_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.equipos
    ADD CONSTRAINT equipos_pkey PRIMARY KEY (id);


--
-- TOC entry 5040 (class 2606 OID 180773)
-- Name: estadios estadios_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.estadios
    ADD CONSTRAINT estadios_pkey PRIMARY KEY (id);


--
-- TOC entry 5010 (class 2606 OID 90465)
-- Name: estadisticas_jugador_partido estadisticas_jugador_partido_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.estadisticas_jugador_partido
    ADD CONSTRAINT estadisticas_jugador_partido_pkey PRIMARY KEY (id);


--
-- TOC entry 5016 (class 2606 OID 107074)
-- Name: estilos_defensivos estilos_defensivos_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.estilos_defensivos
    ADD CONSTRAINT estilos_defensivos_pkey PRIMARY KEY (id);


--
-- TOC entry 5014 (class 2606 OID 107065)
-- Name: estilos_ofensivos estilos_ofensivos_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.estilos_ofensivos
    ADD CONSTRAINT estilos_ofensivos_pkey PRIMARY KEY (id);


--
-- TOC entry 4965 (class 2606 OID 49189)
-- Name: failed_jobs failed_jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_pkey PRIMARY KEY (id);


--
-- TOC entry 4967 (class 2606 OID 49191)
-- Name: failed_jobs failed_jobs_uuid_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_uuid_unique UNIQUE (uuid);


--
-- TOC entry 5028 (class 2606 OID 139813)
-- Name: federaciones federaciones_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.federaciones
    ADD CONSTRAINT federaciones_pkey PRIMARY KEY (id);


--
-- TOC entry 4992 (class 2606 OID 49318)
-- Name: foro_comentarios foro_comentarios_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.foro_comentarios
    ADD CONSTRAINT foro_comentarios_pkey PRIMARY KEY (id);


--
-- TOC entry 4990 (class 2606 OID 49304)
-- Name: foro_posts foro_posts_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.foro_posts
    ADD CONSTRAINT foro_posts_pkey PRIMARY KEY (id);


--
-- TOC entry 4988 (class 2606 OID 49295)
-- Name: historial_enfrentamientos historial_enfrentamientos_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.historial_enfrentamientos
    ADD CONSTRAINT historial_enfrentamientos_pkey PRIMARY KEY (id);


--
-- TOC entry 5020 (class 2606 OID 107100)
-- Name: instrucciones_individuales instrucciones_individuales_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.instrucciones_individuales
    ADD CONSTRAINT instrucciones_individuales_pkey PRIMARY KEY (id);


--
-- TOC entry 5022 (class 2606 OID 107119)
-- Name: instrucciones_portero instrucciones_portero_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.instrucciones_portero
    ADD CONSTRAINT instrucciones_portero_pkey PRIMARY KEY (id);


--
-- TOC entry 5000 (class 2606 OID 65903)
-- Name: jugadores jugadores_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.jugadores
    ADD CONSTRAINT jugadores_pkey PRIMARY KEY (id);


--
-- TOC entry 4957 (class 2606 OID 49161)
-- Name: migrations migrations_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.migrations
    ADD CONSTRAINT migrations_pkey PRIMARY KEY (id);


--
-- TOC entry 5026 (class 2606 OID 123440)
-- Name: partidos partidos_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.partidos
    ADD CONSTRAINT partidos_pkey PRIMARY KEY (id);


--
-- TOC entry 4963 (class 2606 OID 49179)
-- Name: password_reset_tokens password_reset_tokens_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.password_reset_tokens
    ADD CONSTRAINT password_reset_tokens_pkey PRIMARY KEY (email);


--
-- TOC entry 4978 (class 2606 OID 49221)
-- Name: permisos permisos_nombre_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.permisos
    ADD CONSTRAINT permisos_nombre_unique UNIQUE (nombre);


--
-- TOC entry 4980 (class 2606 OID 49219)
-- Name: permisos permisos_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.permisos
    ADD CONSTRAINT permisos_pkey PRIMARY KEY (id);


--
-- TOC entry 4969 (class 2606 OID 49200)
-- Name: personal_access_tokens personal_access_tokens_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.personal_access_tokens
    ADD CONSTRAINT personal_access_tokens_pkey PRIMARY KEY (id);


--
-- TOC entry 4971 (class 2606 OID 49203)
-- Name: personal_access_tokens personal_access_tokens_token_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.personal_access_tokens
    ADD CONSTRAINT personal_access_tokens_token_unique UNIQUE (token);


--
-- TOC entry 4986 (class 2606 OID 49267)
-- Name: rivales rivales_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.rivales
    ADD CONSTRAINT rivales_pkey PRIMARY KEY (id);


--
-- TOC entry 4982 (class 2606 OID 49228)
-- Name: role_permiso role_permiso_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.role_permiso
    ADD CONSTRAINT role_permiso_pkey PRIMARY KEY (id);


--
-- TOC entry 5018 (class 2606 OID 107081)
-- Name: roles_balon_parado roles_balon_parado_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.roles_balon_parado
    ADD CONSTRAINT roles_balon_parado_pkey PRIMARY KEY (id);


--
-- TOC entry 4974 (class 2606 OID 49212)
-- Name: roles roles_nombre_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.roles
    ADD CONSTRAINT roles_nombre_unique UNIQUE (nombre);


--
-- TOC entry 4976 (class 2606 OID 49210)
-- Name: roles roles_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.roles
    ADD CONSTRAINT roles_pkey PRIMARY KEY (id);


--
-- TOC entry 5038 (class 2606 OID 164389)
-- Name: selecciones selecciones_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.selecciones
    ADD CONSTRAINT selecciones_pkey PRIMARY KEY (id);


--
-- TOC entry 5004 (class 2606 OID 66133)
-- Name: tactica_jugador tactica_jugador_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.tactica_jugador
    ADD CONSTRAINT tactica_jugador_pkey PRIMARY KEY (id);


--
-- TOC entry 5006 (class 2606 OID 66145)
-- Name: tactica_jugador tactica_jugador_tactica_id_jugador_id_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.tactica_jugador
    ADD CONSTRAINT tactica_jugador_tactica_id_jugador_id_unique UNIQUE (tactica_id, jugador_id);


--
-- TOC entry 5002 (class 2606 OID 66121)
-- Name: tacticas_predefinidas tacticas_predefinidas_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.tacticas_predefinidas
    ADD CONSTRAINT tacticas_predefinidas_pkey PRIMARY KEY (id);


--
-- TOC entry 5008 (class 2606 OID 90458)
-- Name: tipos_estadisticas tipos_estadisticas_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.tipos_estadisticas
    ADD CONSTRAINT tipos_estadisticas_pkey PRIMARY KEY (id);


--
-- TOC entry 4998 (class 2606 OID 65894)
-- Name: tipos_jugadores tipos_jugadores_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.tipos_jugadores
    ADD CONSTRAINT tipos_jugadores_pkey PRIMARY KEY (id);


--
-- TOC entry 4959 (class 2606 OID 49172)
-- Name: users users_email_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_email_unique UNIQUE (email);


--
-- TOC entry 4961 (class 2606 OID 49170)
-- Name: users users_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (id);


--
-- TOC entry 4972 (class 1259 OID 49201)
-- Name: personal_access_tokens_tokenable_type_tokenable_id_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX personal_access_tokens_tokenable_type_tokenable_id_index ON public.personal_access_tokens USING btree (tokenable_type, tokenable_id);


--
-- TOC entry 5049 (class 2606 OID 65883)
-- Name: alineaciones alineaciones_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.alineaciones
    ADD CONSTRAINT alineaciones_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- TOC entry 5044 (class 2606 OID 49254)
-- Name: analisis_tacticos analisis_tacticos_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.analisis_tacticos
    ADD CONSTRAINT analisis_tacticos_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- TOC entry 5080 (class 2606 OID 139881)
-- Name: competicion_equipo competicion_equipo_competicion_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.competicion_equipo
    ADD CONSTRAINT competicion_equipo_competicion_id_foreign FOREIGN KEY (competicion_id) REFERENCES public.competiciones(id) ON DELETE CASCADE;


--
-- TOC entry 5081 (class 2606 OID 139886)
-- Name: competicion_equipo competicion_equipo_equipo_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.competicion_equipo
    ADD CONSTRAINT competicion_equipo_equipo_id_foreign FOREIGN KEY (equipo_id) REFERENCES public.equipos(id) ON DELETE CASCADE;


--
-- TOC entry 5072 (class 2606 OID 139864)
-- Name: competiciones competiciones_confederacion_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.competiciones
    ADD CONSTRAINT competiciones_confederacion_id_foreign FOREIGN KEY (confederacion_id) REFERENCES public.confederaciones(id) ON DELETE SET NULL;


--
-- TOC entry 5073 (class 2606 OID 139845)
-- Name: competiciones competiciones_division_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.competiciones
    ADD CONSTRAINT competiciones_division_id_foreign FOREIGN KEY (division_id) REFERENCES public.divisiones(id) ON DELETE SET NULL;


--
-- TOC entry 5074 (class 2606 OID 139840)
-- Name: competiciones competiciones_federacion_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.competiciones
    ADD CONSTRAINT competiciones_federacion_id_foreign FOREIGN KEY (federacion_id) REFERENCES public.federaciones(id) ON DELETE SET NULL;


--
-- TOC entry 5079 (class 2606 OID 139828)
-- Name: divisiones divisiones_federacion_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.divisiones
    ADD CONSTRAINT divisiones_federacion_id_foreign FOREIGN KEY (federacion_id) REFERENCES public.federaciones(id) ON DELETE CASCADE;


--
-- TOC entry 5064 (class 2606 OID 139833)
-- Name: equipos equipos_division_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.equipos
    ADD CONSTRAINT equipos_division_id_foreign FOREIGN KEY (division_id) REFERENCES public.divisiones(id) ON DELETE SET NULL;


--
-- TOC entry 5065 (class 2606 OID 139814)
-- Name: equipos equipos_federacion_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.equipos
    ADD CONSTRAINT equipos_federacion_id_foreign FOREIGN KEY (federacion_id) REFERENCES public.federaciones(id) ON DELETE SET NULL;


--
-- TOC entry 5083 (class 2606 OID 180774)
-- Name: estadios estadios_equipo_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.estadios
    ADD CONSTRAINT estadios_equipo_id_foreign FOREIGN KEY (equipo_id) REFERENCES public.equipos(id) ON DELETE SET NULL;


--
-- TOC entry 5061 (class 2606 OID 90466)
-- Name: estadisticas_jugador_partido estadisticas_jugador_partido_jugador_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.estadisticas_jugador_partido
    ADD CONSTRAINT estadisticas_jugador_partido_jugador_id_foreign FOREIGN KEY (jugador_id) REFERENCES public.jugadores(id) ON DELETE CASCADE;


--
-- TOC entry 5062 (class 2606 OID 123456)
-- Name: estadisticas_jugador_partido estadisticas_jugador_partido_partido_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.estadisticas_jugador_partido
    ADD CONSTRAINT estadisticas_jugador_partido_partido_id_foreign FOREIGN KEY (partido_id) REFERENCES public.partidos(id) ON DELETE CASCADE;


--
-- TOC entry 5063 (class 2606 OID 90471)
-- Name: estadisticas_jugador_partido estadisticas_jugador_partido_tipo_estadistica_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.estadisticas_jugador_partido
    ADD CONSTRAINT estadisticas_jugador_partido_tipo_estadistica_id_foreign FOREIGN KEY (tipo_estadistica_id) REFERENCES public.tipos_estadisticas(id) ON DELETE CASCADE;


--
-- TOC entry 5078 (class 2606 OID 139859)
-- Name: federaciones federaciones_confederacion_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.federaciones
    ADD CONSTRAINT federaciones_confederacion_id_foreign FOREIGN KEY (confederacion_id) REFERENCES public.confederaciones(id) ON DELETE SET NULL;


--
-- TOC entry 5066 (class 2606 OID 197149)
-- Name: equipos fk_equipos_user; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.equipos
    ADD CONSTRAINT fk_equipos_user FOREIGN KEY (user_id) REFERENCES public.users(id);


--
-- TOC entry 5047 (class 2606 OID 49319)
-- Name: foro_comentarios foro_comentarios_post_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.foro_comentarios
    ADD CONSTRAINT foro_comentarios_post_id_foreign FOREIGN KEY (post_id) REFERENCES public.foro_posts(id) ON DELETE CASCADE;


--
-- TOC entry 5048 (class 2606 OID 49324)
-- Name: foro_comentarios foro_comentarios_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.foro_comentarios
    ADD CONSTRAINT foro_comentarios_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- TOC entry 5046 (class 2606 OID 49305)
-- Name: foro_posts foro_posts_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.foro_posts
    ADD CONSTRAINT foro_posts_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- TOC entry 5069 (class 2606 OID 107106)
-- Name: instrucciones_individuales instrucciones_individuales_jugador_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.instrucciones_individuales
    ADD CONSTRAINT instrucciones_individuales_jugador_id_foreign FOREIGN KEY (jugador_id) REFERENCES public.jugadores(id) ON DELETE CASCADE;


--
-- TOC entry 5070 (class 2606 OID 107101)
-- Name: instrucciones_individuales instrucciones_individuales_tactica_predefinida_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.instrucciones_individuales
    ADD CONSTRAINT instrucciones_individuales_tactica_predefinida_id_foreign FOREIGN KEY (tactica_predefinida_id) REFERENCES public.tacticas_predefinidas(id) ON DELETE CASCADE;


--
-- TOC entry 5071 (class 2606 OID 107120)
-- Name: instrucciones_portero instrucciones_portero_tactica_predefinida_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.instrucciones_portero
    ADD CONSTRAINT instrucciones_portero_tactica_predefinida_id_foreign FOREIGN KEY (tactica_predefinida_id) REFERENCES public.tacticas_predefinidas(id) ON DELETE CASCADE;


--
-- TOC entry 5050 (class 2606 OID 107046)
-- Name: jugadores jugadores_equipo_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.jugadores
    ADD CONSTRAINT jugadores_equipo_id_foreign FOREIGN KEY (equipo_id) REFERENCES public.equipos(id) ON DELETE SET NULL;


--
-- TOC entry 5051 (class 2606 OID 164395)
-- Name: jugadores jugadores_seleccion_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.jugadores
    ADD CONSTRAINT jugadores_seleccion_id_foreign FOREIGN KEY (seleccion_id) REFERENCES public.selecciones(id) ON DELETE SET NULL;


--
-- TOC entry 5052 (class 2606 OID 65904)
-- Name: jugadores jugadores_tipo_jugador_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.jugadores
    ADD CONSTRAINT jugadores_tipo_jugador_id_foreign FOREIGN KEY (tipo_jugador_id) REFERENCES public.tipos_jugadores(id) ON DELETE CASCADE;


--
-- TOC entry 5075 (class 2606 OID 123441)
-- Name: partidos partidos_competicion_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.partidos
    ADD CONSTRAINT partidos_competicion_id_foreign FOREIGN KEY (competicion_id) REFERENCES public.competiciones(id) ON DELETE CASCADE;


--
-- TOC entry 5076 (class 2606 OID 123446)
-- Name: partidos partidos_equipo_local_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.partidos
    ADD CONSTRAINT partidos_equipo_local_id_foreign FOREIGN KEY (equipo_local_id) REFERENCES public.equipos(id) ON DELETE CASCADE;


--
-- TOC entry 5077 (class 2606 OID 123451)
-- Name: partidos partidos_equipo_visitante_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.partidos
    ADD CONSTRAINT partidos_equipo_visitante_id_foreign FOREIGN KEY (equipo_visitante_id) REFERENCES public.equipos(id) ON DELETE CASCADE;


--
-- TOC entry 5045 (class 2606 OID 49268)
-- Name: rivales rivales_analisis_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.rivales
    ADD CONSTRAINT rivales_analisis_id_foreign FOREIGN KEY (analisis_id) REFERENCES public.analisis_tacticos(id) ON DELETE CASCADE;


--
-- TOC entry 5042 (class 2606 OID 49234)
-- Name: role_permiso role_permiso_permiso_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.role_permiso
    ADD CONSTRAINT role_permiso_permiso_id_foreign FOREIGN KEY (permiso_id) REFERENCES public.permisos(id) ON DELETE CASCADE;


--
-- TOC entry 5043 (class 2606 OID 49229)
-- Name: role_permiso role_permiso_role_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.role_permiso
    ADD CONSTRAINT role_permiso_role_id_foreign FOREIGN KEY (role_id) REFERENCES public.roles(id) ON DELETE CASCADE;


--
-- TOC entry 5067 (class 2606 OID 107087)
-- Name: roles_balon_parado roles_balon_parado_jugador_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.roles_balon_parado
    ADD CONSTRAINT roles_balon_parado_jugador_id_foreign FOREIGN KEY (jugador_id) REFERENCES public.jugadores(id) ON DELETE CASCADE;


--
-- TOC entry 5068 (class 2606 OID 107082)
-- Name: roles_balon_parado roles_balon_parado_tactica_predefinida_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.roles_balon_parado
    ADD CONSTRAINT roles_balon_parado_tactica_predefinida_id_foreign FOREIGN KEY (tactica_predefinida_id) REFERENCES public.tacticas_predefinidas(id) ON DELETE CASCADE;


--
-- TOC entry 5082 (class 2606 OID 164390)
-- Name: selecciones selecciones_confederacion_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.selecciones
    ADD CONSTRAINT selecciones_confederacion_id_foreign FOREIGN KEY (confederacion_id) REFERENCES public.confederaciones(id) ON DELETE SET NULL;


--
-- TOC entry 5059 (class 2606 OID 66139)
-- Name: tactica_jugador tactica_jugador_jugador_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.tactica_jugador
    ADD CONSTRAINT tactica_jugador_jugador_id_foreign FOREIGN KEY (jugador_id) REFERENCES public.jugadores(id) ON DELETE CASCADE;


--
-- TOC entry 5060 (class 2606 OID 66134)
-- Name: tactica_jugador tactica_jugador_tactica_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.tactica_jugador
    ADD CONSTRAINT tactica_jugador_tactica_id_foreign FOREIGN KEY (tactica_id) REFERENCES public.tacticas_predefinidas(id) ON DELETE CASCADE;


--
-- TOC entry 5053 (class 2606 OID 107140)
-- Name: tacticas_predefinidas tacticas_predefinidas_alineacion_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.tacticas_predefinidas
    ADD CONSTRAINT tacticas_predefinidas_alineacion_id_foreign FOREIGN KEY (alineacion_id) REFERENCES public.alineaciones(id) ON DELETE SET NULL;


--
-- TOC entry 5054 (class 2606 OID 66122)
-- Name: tacticas_predefinidas tacticas_predefinidas_creada_por_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.tacticas_predefinidas
    ADD CONSTRAINT tacticas_predefinidas_creada_por_foreign FOREIGN KEY (creada_por) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- TOC entry 5055 (class 2606 OID 107135)
-- Name: tacticas_predefinidas tacticas_predefinidas_equipo_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.tacticas_predefinidas
    ADD CONSTRAINT tacticas_predefinidas_equipo_id_foreign FOREIGN KEY (equipo_id) REFERENCES public.equipos(id) ON DELETE SET NULL;


--
-- TOC entry 5056 (class 2606 OID 107130)
-- Name: tacticas_predefinidas tacticas_predefinidas_estilo_defensivo_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.tacticas_predefinidas
    ADD CONSTRAINT tacticas_predefinidas_estilo_defensivo_id_foreign FOREIGN KEY (estilo_defensivo_id) REFERENCES public.estilos_defensivos(id) ON DELETE SET NULL;


--
-- TOC entry 5057 (class 2606 OID 107125)
-- Name: tacticas_predefinidas tacticas_predefinidas_estilo_ofensivo_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.tacticas_predefinidas
    ADD CONSTRAINT tacticas_predefinidas_estilo_ofensivo_id_foreign FOREIGN KEY (estilo_ofensivo_id) REFERENCES public.estilos_ofensivos(id) ON DELETE SET NULL;


--
-- TOC entry 5058 (class 2606 OID 107051)
-- Name: tacticas_predefinidas tacticas_predefinidas_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.tacticas_predefinidas
    ADD CONSTRAINT tacticas_predefinidas_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- TOC entry 5041 (class 2606 OID 49240)
-- Name: users users_role_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_role_id_foreign FOREIGN KEY (role_id) REFERENCES public.roles(id);


-- Completed on 2026-05-23 17:07:05

--
-- PostgreSQL database dump complete
--

