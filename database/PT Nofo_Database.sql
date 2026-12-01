--
-- PostgreSQL database dump
--

\restrict OKBVIvRMldeybnLL1IdKvQ05mKaRdAgy6kz1pX0NbbX14ZF3jtz36IltSZr4sKm

-- Dumped from database version 18.6
-- Dumped by pg_dump version 18.6

-- Started on 2026-11-30 20:43:39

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
-- TOC entry 219 (class 1259 OID 24894)
-- Name: assigned_to; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.assigned_to (
    employeeid character varying(10) NOT NULL,
    farmergroupid character varying(10) NOT NULL
);


--
-- TOC entry 220 (class 1259 OID 24899)
-- Name: b2bclient; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.b2bclient (
    clientid character varying(10) NOT NULL,
    namaperusahaan character varying(100) NOT NULL,
    jenisbisnis character varying(100) NOT NULL,
    alamat text NOT NULL,
    kontak character varying(20) NOT NULL,
    status character varying(10) NOT NULL,
    CONSTRAINT b2bclient_status_check CHECK (((status)::text = ANY (ARRAY[('Aktif'::character varying)::text, ('Non-Aktif'::character varying)::text])))
);


--
-- TOC entry 221 (class 1259 OID 24911)
-- Name: documentrevision; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.documentrevision (
    revisionid character varying(10) NOT NULL,
    archiveid character varying(10) NOT NULL,
    nomorrevisi integer NOT NULL,
    tanggalrevisi date NOT NULL,
    keterangan text NOT NULL,
    CONSTRAINT revision_nomor_check CHECK ((nomorrevisi > 0))
);


--
-- TOC entry 222 (class 1259 OID 24922)
-- Name: employee; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.employee (
    employeeid character varying(10) NOT NULL,
    nama character varying(100) NOT NULL,
    notelp character varying(20) NOT NULL,
    email character varying(100) NOT NULL,
    status character varying(10) NOT NULL,
    CONSTRAINT employee_status_check CHECK (((status)::text = ANY (ARRAY[('Aktif'::character varying)::text, ('Non-Aktif'::character varying)::text])))
);


--
-- TOC entry 223 (class 1259 OID 24931)
-- Name: farmergroup; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.farmergroup (
    farmergroupid character varying(10) NOT NULL,
    namakelompok character varying(100) NOT NULL,
    lokasi character varying(150) NOT NULL,
    komoditas character varying(100) NOT NULL,
    kontak character varying(20) NOT NULL
);


--
-- TOC entry 224 (class 1259 OID 24939)
-- Name: fieldagronomist; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.fieldagronomist (
    employeeid character varying(10) NOT NULL,
    spesialisasi character varying(100) NOT NULL
);


--
-- TOC entry 225 (class 1259 OID 24944)
-- Name: fieldtask; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.fieldtask (
    taskid character varying(10) NOT NULL,
    farmergroupid character varying(10) NOT NULL,
    jenistugas character varying(100) NOT NULL,
    deskripsi text NOT NULL,
    lokasi character varying(150) NOT NULL,
    tglpenugasan date NOT NULL,
    tglselesai date NOT NULL,
    status character varying(20) NOT NULL,
    prioritas character varying(10) NOT NULL,
    CONSTRAINT cek_tanggal CHECK ((tglselesai >= tglpenugasan)),
    CONSTRAINT fieldtask_prioritas_check CHECK (((prioritas)::text = ANY (ARRAY[('Rendah'::character varying)::text, ('Sedang'::character varying)::text, ('Tinggi'::character varying)::text]))),
    CONSTRAINT fieldtask_status_check CHECK (((status)::text = ANY (ARRAY[('Assigned'::character varying)::text, ('On Field'::character varying)::text, ('Pending Review'::character varying)::text, ('Completed'::character varying)::text])))
);


--
-- TOC entry 226 (class 1259 OID 24961)
-- Name: logisticsofficer; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.logisticsofficer (
    employeeid character varying(10) NOT NULL,
    areatanggungjawab character varying(100) NOT NULL
);


--
-- TOC entry 227 (class 1259 OID 24966)
-- Name: mengerjakan; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.mengerjakan (
    employeeid character varying(10) NOT NULL,
    taskid character varying(10) NOT NULL
);


--
-- TOC entry 228 (class 1259 OID 24971)
-- Name: po_dokumen; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.po_dokumen (
    poid character varying(10) NOT NULL,
    archiveid character varying(10) NOT NULL
);


--
-- TOC entry 229 (class 1259 OID 24976)
-- Name: purchaseorder; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.purchaseorder (
    poid character varying(10) NOT NULL,
    clientid character varying(10) NOT NULL,
    tanggalpesanan date NOT NULL,
    jumlahpesanan integer NOT NULL,
    statuspesanan character varying(20) NOT NULL,
    CONSTRAINT purchaseorder_jumlahpesanan_check CHECK ((jumlahpesanan > 0)),
    CONSTRAINT purchaseorder_statuspesanan_check CHECK (((statuspesanan)::text = ANY (ARRAY[('Diproses'::character varying)::text, ('Dikirim'::character varying)::text, ('Selesai'::character varying)::text, ('Dibatalkan'::character varying)::text])))
);


--
-- TOC entry 230 (class 1259 OID 24986)
-- Name: task_po; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.task_po (
    taskid character varying(10) NOT NULL,
    poid character varying(10) NOT NULL
);


--
-- TOC entry 231 (class 1259 OID 24991)
-- Name: transactionarchive; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.transactionarchive (
    archiveid character varying(10) NOT NULL,
    namadokumen character varying(150) NOT NULL,
    jenisdokumen character varying(50) NOT NULL,
    tanggalarsip date NOT NULL,
    lokasifile character varying(255) NOT NULL,
    statusarsip character varying(20) NOT NULL,
    CONSTRAINT transactionarchive_status_check CHECK (((statusarsip)::text = ANY (ARRAY[('Aktif'::character varying)::text, ('Nonaktif'::character varying)::text])))
);


--
-- TOC entry 232 (class 1259 OID 25001)
-- Name: v_beban_kerja; Type: VIEW; Schema: public; Owner: -
--

CREATE VIEW public.v_beban_kerja AS
 SELECT e.employeeid,
    e.nama,
        CASE
            WHEN (fa.employeeid IS NOT NULL) THEN 'Field Agronomist'::text
            WHEN (lo.employeeid IS NOT NULL) THEN 'Logistics Officer'::text
            ELSE 'Non-lapangan'::text
        END AS peran_staf,
    e.status,
    count(*) FILTER (WHERE ((ft.status)::text <> 'Completed'::text)) AS task_aktif,
    count(ft.taskid) AS total_task
   FROM ((((public.employee e
     LEFT JOIN public.fieldagronomist fa ON (((fa.employeeid)::text = (e.employeeid)::text)))
     LEFT JOIN public.logisticsofficer lo ON (((lo.employeeid)::text = (e.employeeid)::text)))
     LEFT JOIN public.mengerjakan m ON (((m.employeeid)::text = (e.employeeid)::text)))
     LEFT JOIN public.fieldtask ft ON (((ft.taskid)::text = (m.taskid)::text)))
  GROUP BY e.employeeid, e.nama, fa.employeeid, lo.employeeid, e.status;


--
-- TOC entry 5105 (class 0 OID 24894)
-- Dependencies: 219
-- Data for Name: assigned_to; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.assigned_to (employeeid, farmergroupid) FROM stdin;
EMP001	FG001
EMP002	FG002
EMP003	FG003
EMP004	FG004
EMP005	FG005
\.


--
-- TOC entry 5106 (class 0 OID 24899)
-- Dependencies: 220
-- Data for Name: b2bclient; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.b2bclient (clientid, namaperusahaan, jenisbisnis, alamat, kontak, status) FROM stdin;
CL001	PT Agro Makmur	Distributor	Bogor	081234568001	Aktif
CL002	PT Pangan Sejahtera	Pengolahan Pangan	Jakarta	081234568002	Aktif
CL003	CV Tani Nusantara	Perdagangan	Bandung	081234568003	Aktif
CL004	PT Hasil Bumi	Eksportir	Surabaya	081234568004	Aktif
CL005	CV Mitra Pangan	Distributor	Semarang	081234568005	Aktif
\.


--
-- TOC entry 5107 (class 0 OID 24911)
-- Dependencies: 221
-- Data for Name: documentrevision; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.documentrevision (revisionid, archiveid, nomorrevisi, tanggalrevisi, keterangan) FROM stdin;
REV001	AR001	1	2026-11-02	Perbaikan informasi transaksi padi
REV002	AR002	1	2026-11-04	Perbaikan jumlah transaksi jagung
REV003	AR003	1	2026-11-06	Perubahan informasi surat jalan cabai
REV004	AR004	1	2026-11-09	Perbaikan informasi pembayaran tomat
REV005	AR005	1	2026-11-11	Pembaruan dokumen penjualan kentang
\.


--
-- TOC entry 5108 (class 0 OID 24922)
-- Dependencies: 222
-- Data for Name: employee; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.employee (employeeid, nama, notelp, email, status) FROM stdin;
EMP001	Andi Pratama	081234560001	andi@nofo.com	Aktif
EMP002	Budi Santoso	081234560002	budi@nofo.com	Aktif
EMP003	Citra Maharani	081234560003	citra@nofo.com	Aktif
EMP004	Dimas Saputra	081234560004	dimas@nofo.com	Aktif
EMP005	Eka Putri	081234560005	eka@nofo.com	Aktif
EMP006	Fajar Ramadhan	081234560006	fajar@nofo.com	Aktif
EMP007	Gina Lestari	081234560007	gina@nofo.com	Aktif
EMP008	Hendra Wijaya	081234560008	hendra@nofo.com	Aktif
EMP009	Intan Permata	081234560009	intan@nofo.com	Aktif
EMP010	Joko Prasetyo	081234560010	joko@nofo.com	Aktif
\.


--
-- TOC entry 5109 (class 0 OID 24931)
-- Dependencies: 223
-- Data for Name: farmergroup; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.farmergroup (farmergroupid, namakelompok, lokasi, komoditas, kontak) FROM stdin;
FG001	Tani Makmur	Bogor	Padi	081234567801
FG002	Tani Sejahtera	Sukabumi	Jagung	081234567802
FG003	Tani Mandiri	Cianjur	Cabai	081234567803
FG004	Tani Bersama	Bandung	Tomat	081234567804
FG005	Tani Jaya	Garut	Kentang	081234567805
\.


--
-- TOC entry 5110 (class 0 OID 24939)
-- Dependencies: 224
-- Data for Name: fieldagronomist; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.fieldagronomist (employeeid, spesialisasi) FROM stdin;
EMP001	Budidaya Padi
EMP002	Pengendalian Hama
EMP003	Kesuburan Tanah
EMP004	Manajemen Irigasi
EMP005	Agronomi Hortikultura
\.


--
-- TOC entry 5111 (class 0 OID 24944)
-- Dependencies: 225
-- Data for Name: fieldtask; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.fieldtask (taskid, farmergroupid, jenistugas, deskripsi, lokasi, tglpenugasan, tglselesai, status, prioritas) FROM stdin;
TS001	FG001	Monitoring Tanaman	Memantau pertumbuhan tanaman padi	Bogor	2026-11-01	2026-11-05	Assigned	Tinggi
TS002	FG002	Pemeriksaan Lahan	Memeriksa kondisi lahan jagung	Sukabumi	2026-11-03	2026-11-08	On Field	Sedang
TS003	FG003	Pengendalian Hama	Melakukan pengendalian hama cabai	Cianjur	2026-11-05	2026-11-12	Pending Review	Tinggi
TS004	FG004	Pemupukan	Melakukan pemupukan tanaman tomat	Bandung	2026-11-10	2026-11-17	On Field	Sedang
TS005	FG005	Evaluasi Panen	Mengevaluasi hasil panen kentang	Garut	2026-11-12	2026-11-20	Completed	Rendah
\.


--
-- TOC entry 5112 (class 0 OID 24961)
-- Dependencies: 226
-- Data for Name: logisticsofficer; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.logisticsofficer (employeeid, areatanggungjawab) FROM stdin;
EMP006	Bogor
EMP007	Sukabumi
EMP008	Cianjur
EMP009	Bandung
EMP010	Garut
\.


--
-- TOC entry 5113 (class 0 OID 24966)
-- Dependencies: 227
-- Data for Name: mengerjakan; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.mengerjakan (employeeid, taskid) FROM stdin;
EMP001	TS001
EMP002	TS002
EMP003	TS003
EMP004	TS004
EMP005	TS005
\.


--
-- TOC entry 5114 (class 0 OID 24971)
-- Dependencies: 228
-- Data for Name: po_dokumen; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.po_dokumen (poid, archiveid) FROM stdin;
PO001	AR001
PO002	AR002
PO003	AR003
PO004	AR004
PO005	AR005
\.


--
-- TOC entry 5115 (class 0 OID 24976)
-- Dependencies: 229
-- Data for Name: purchaseorder; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.purchaseorder (poid, clientid, tanggalpesanan, jumlahpesanan, statuspesanan) FROM stdin;
PO001	CL001	2026-11-01	500	Diproses
PO002	CL002	2026-11-03	1000	Dikirim
PO003	CL003	2026-11-05	750	Selesai
PO004	CL004	2026-11-08	1200	Diproses
PO005	CL005	2026-11-10	600	Dikirim
\.


--
-- TOC entry 5116 (class 0 OID 24986)
-- Dependencies: 230
-- Data for Name: task_po; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.task_po (taskid, poid) FROM stdin;
TS001	PO001
TS002	PO002
TS003	PO003
TS004	PO004
TS005	PO005
\.


--
-- TOC entry 5117 (class 0 OID 24991)
-- Dependencies: 231
-- Data for Name: transactionarchive; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.transactionarchive (archiveid, namadokumen, jenisdokumen, tanggalarsip, lokasifile, statusarsip) FROM stdin;
AR001	Transaksi Penjualan Padi	Invoice	2026-11-01	/arsip/invoice_padi.pdf	Aktif
AR002	Transaksi Penjualan Jagung	Invoice	2026-11-03	/arsip/invoice_jagung.pdf	Aktif
AR003	Surat Jalan Cabai	Surat Jalan	2026-11-05	/arsip/surat_jalan_cabai.pdf	Aktif
AR004	Bukti Pembayaran Tomat	Pembayaran	2026-11-08	/arsip/pembayaran_tomat.pdf	Aktif
AR005	Dokumen Penjualan Kentang	Invoice	2026-11-10	/arsip/invoice_kentang.pdf	Aktif
\.


--
-- TOC entry 4917 (class 2606 OID 25007)
-- Name: assigned_to pk_assigned_to; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.assigned_to
    ADD CONSTRAINT pk_assigned_to PRIMARY KEY (employeeid, farmergroupid);


--
-- TOC entry 4919 (class 2606 OID 25009)
-- Name: b2bclient pk_b2bclient; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.b2bclient
    ADD CONSTRAINT pk_b2bclient PRIMARY KEY (clientid);


--
-- TOC entry 4921 (class 2606 OID 25011)
-- Name: documentrevision pk_documentrevision; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.documentrevision
    ADD CONSTRAINT pk_documentrevision PRIMARY KEY (revisionid);


--
-- TOC entry 4923 (class 2606 OID 25013)
-- Name: employee pk_employee; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.employee
    ADD CONSTRAINT pk_employee PRIMARY KEY (employeeid);


--
-- TOC entry 4927 (class 2606 OID 25015)
-- Name: farmergroup pk_farmergroup; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.farmergroup
    ADD CONSTRAINT pk_farmergroup PRIMARY KEY (farmergroupid);


--
-- TOC entry 4929 (class 2606 OID 25017)
-- Name: fieldagronomist pk_fieldagronomist; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.fieldagronomist
    ADD CONSTRAINT pk_fieldagronomist PRIMARY KEY (employeeid);


--
-- TOC entry 4931 (class 2606 OID 25019)
-- Name: fieldtask pk_fieldtask; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.fieldtask
    ADD CONSTRAINT pk_fieldtask PRIMARY KEY (taskid);


--
-- TOC entry 4933 (class 2606 OID 25021)
-- Name: logisticsofficer pk_logisticsofficer; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.logisticsofficer
    ADD CONSTRAINT pk_logisticsofficer PRIMARY KEY (employeeid);


--
-- TOC entry 4935 (class 2606 OID 25023)
-- Name: mengerjakan pk_mengerjakan; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.mengerjakan
    ADD CONSTRAINT pk_mengerjakan PRIMARY KEY (employeeid, taskid);


--
-- TOC entry 4937 (class 2606 OID 25025)
-- Name: po_dokumen pk_po_dokumen; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.po_dokumen
    ADD CONSTRAINT pk_po_dokumen PRIMARY KEY (poid, archiveid);


--
-- TOC entry 4939 (class 2606 OID 25027)
-- Name: purchaseorder pk_purchaseorder; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.purchaseorder
    ADD CONSTRAINT pk_purchaseorder PRIMARY KEY (poid);


--
-- TOC entry 4941 (class 2606 OID 25029)
-- Name: task_po pk_task_po; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.task_po
    ADD CONSTRAINT pk_task_po PRIMARY KEY (taskid, poid);


--
-- TOC entry 4943 (class 2606 OID 25031)
-- Name: transactionarchive pk_transactionarchive; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.transactionarchive
    ADD CONSTRAINT pk_transactionarchive PRIMARY KEY (archiveid);


--
-- TOC entry 4925 (class 2606 OID 25033)
-- Name: employee uq_employee_email; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.employee
    ADD CONSTRAINT uq_employee_email UNIQUE (email);


--
-- TOC entry 4944 (class 2606 OID 25034)
-- Name: assigned_to fk_assigned_to_employee; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.assigned_to
    ADD CONSTRAINT fk_assigned_to_employee FOREIGN KEY (employeeid) REFERENCES public.employee(employeeid);


--
-- TOC entry 4945 (class 2606 OID 25039)
-- Name: assigned_to fk_assigned_to_farmergroup; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.assigned_to
    ADD CONSTRAINT fk_assigned_to_farmergroup FOREIGN KEY (farmergroupid) REFERENCES public.farmergroup(farmergroupid);


--
-- TOC entry 4946 (class 2606 OID 25044)
-- Name: documentrevision fk_documentrevision_archive; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.documentrevision
    ADD CONSTRAINT fk_documentrevision_archive FOREIGN KEY (archiveid) REFERENCES public.transactionarchive(archiveid);


--
-- TOC entry 4947 (class 2606 OID 25049)
-- Name: fieldagronomist fk_fieldagronomist_employee; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.fieldagronomist
    ADD CONSTRAINT fk_fieldagronomist_employee FOREIGN KEY (employeeid) REFERENCES public.employee(employeeid);


--
-- TOC entry 4948 (class 2606 OID 25054)
-- Name: fieldtask fk_fieldtask_farmergroup; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.fieldtask
    ADD CONSTRAINT fk_fieldtask_farmergroup FOREIGN KEY (farmergroupid) REFERENCES public.farmergroup(farmergroupid);


--
-- TOC entry 4949 (class 2606 OID 25059)
-- Name: logisticsofficer fk_logisticsofficer_employee; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.logisticsofficer
    ADD CONSTRAINT fk_logisticsofficer_employee FOREIGN KEY (employeeid) REFERENCES public.employee(employeeid);


--
-- TOC entry 4950 (class 2606 OID 25064)
-- Name: mengerjakan fk_mengerjakan_employee; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.mengerjakan
    ADD CONSTRAINT fk_mengerjakan_employee FOREIGN KEY (employeeid) REFERENCES public.employee(employeeid);


--
-- TOC entry 4951 (class 2606 OID 25069)
-- Name: mengerjakan fk_mengerjakan_fieldtask; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.mengerjakan
    ADD CONSTRAINT fk_mengerjakan_fieldtask FOREIGN KEY (taskid) REFERENCES public.fieldtask(taskid);


--
-- TOC entry 4952 (class 2606 OID 25074)
-- Name: po_dokumen fk_po_dokumen_archive; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.po_dokumen
    ADD CONSTRAINT fk_po_dokumen_archive FOREIGN KEY (archiveid) REFERENCES public.transactionarchive(archiveid);


--
-- TOC entry 4953 (class 2606 OID 25079)
-- Name: po_dokumen fk_po_dokumen_purchaseorder; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.po_dokumen
    ADD CONSTRAINT fk_po_dokumen_purchaseorder FOREIGN KEY (poid) REFERENCES public.purchaseorder(poid);


--
-- TOC entry 4954 (class 2606 OID 25084)
-- Name: purchaseorder fk_purchaseorder_b2bclient; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.purchaseorder
    ADD CONSTRAINT fk_purchaseorder_b2bclient FOREIGN KEY (clientid) REFERENCES public.b2bclient(clientid);


--
-- TOC entry 4955 (class 2606 OID 25089)
-- Name: task_po fk_task_po_fieldtask; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.task_po
    ADD CONSTRAINT fk_task_po_fieldtask FOREIGN KEY (taskid) REFERENCES public.fieldtask(taskid);


--
-- TOC entry 4956 (class 2606 OID 25094)
-- Name: task_po fk_task_po_purchaseorder; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.task_po
    ADD CONSTRAINT fk_task_po_purchaseorder FOREIGN KEY (poid) REFERENCES public.purchaseorder(poid);


-- Completed on 2026-11-30 20:43:40

--
-- PostgreSQL database dump complete
--

\unrestrict OKBVIvRMldeybnLL1IdKvQ05mKaRdAgy6kz1pX0NbbX14ZF3jtz36IltSZr4sKm

