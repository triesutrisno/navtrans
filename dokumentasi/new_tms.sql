/*==============================================================*/
/* DBMS name:      PostgreSQL 8                                 */
/* Created on:     25/04/2026 17:43:30                          */
/*==============================================================*/


drop index JENIS_SIM_DRIVER_FK;

drop index M_TRANSPORTER_DRIVER_FK;

drop index DRIVER_PK;

drop table DRIVER;

drop index M_TRANSPORTER_FLEET_FK;

drop index DRIVER_FLEET_FK;

drop index FLEET_JENIS_FLEET_FK;

drop index FLEET_PK;

drop table FLEET;

drop index FLEET_JENIS_PK;

drop table FLEET_JENIS;

drop index JENIS_SIM_PK;

drop table JENIS_SIM;

drop index M_KEC___M_CUSTOMER_FK;

drop index M_CUSTOMER_PK;

drop table M_CUSTOMER;

drop index M_KOTA___M_KECAMATAN_FK;

drop index M_KECAMATAN_PK;

drop table M_KECAMATAN;

drop index M_OUM_M_KONVERSI_FK;

drop index M_KONVERSI_PK;

drop table M_KONVERSI;

drop index M_PROPINSI___M_KOTA_FK;

drop index M_KOTA_PK;

drop table M_KOTA;

drop index M_KECAMATAN_M_LOKASI_FK;

drop index M_LOKASI_PK;

drop table M_LOKASI;

drop index M_OUM_M_MATERIAL_FK;

drop index M_MATERIAL_PK;

drop table M_MATERIAL;

drop index M_OUM_PK;

drop table M_OUM;

drop index M_PROPINSI_PK;

drop table M_PROPINSI;

drop index M_TRANPORTER_PK;

drop table M_TRANPORTER;

drop index M_TYPE_PK;

drop table M_TYPE;

drop index M_TYPE_ORDER_FK;

drop index M_LOKASI_ORDER_1_FK;

drop index M_MATERIAL_ORDER_FK;

drop index M_CUSTOMER_ORDER_FK;

drop index ORDER_PK;

drop table "ORDER";

drop index FLEET_FLEET_FK;

drop index DRIVER_SHIPMENT_FK;

drop index M_LOKASI_SHIPMENT_1_FK;

drop index ORDER_SHIPMENT_FK;

drop index SHIPMENT_PK;

drop table SHIPMENT;

/*==============================================================*/
/* Table: DRIVER                                                */
/*==============================================================*/
create table DRIVER (
   DRIVER_ID            INT4                 not null,
   JNS_SIM_ID           INT4                 null,
   TRANSPORTER_ID       INT4                 null,
   DRIVER_NAMA          VARCHAR(100)         null,
   DRIVER_KTP           VARCHAR(20)          null,
   DRIVER_HP            VARCHAR(20)          null,
   DRIVER_NO_SIM        VARCHAR(20)          null,
   DRIVER_NO_BPJS       VARCHAR(20)          null,
   TGL_EXPIRED_SIM      DATE                 null,
   FLAG_BLOKIR          VARCHAR(2)           null,
   DRIVER_STATUS        VARCHAR(2)           null,
   CREATE_BY            INT4                 null,
   CRETAE_DATE          DATE                 null,
   UPDATE_BY            INT4                 null,
   UPDATE_DATE          DATE                 null,
   DELETE_BY            INT4                 null,
   DELETE_DATE          DATE                 null,
   FLAG_DELETE          VARCHAR(2)           null,
   constraint PK_DRIVER primary key (DRIVER_ID)
);

comment on table DRIVER is
'tabel untuk menyimpan data master driver';

/*==============================================================*/
/* Index: DRIVER_PK                                             */
/*==============================================================*/
create unique index DRIVER_PK on DRIVER (
DRIVER_ID
);

/*==============================================================*/
/* Index: M_TRANSPORTER_DRIVER_FK                               */
/*==============================================================*/
create  index M_TRANSPORTER_DRIVER_FK on DRIVER (
TRANSPORTER_ID
);

/*==============================================================*/
/* Index: JENIS_SIM_DRIVER_FK                                   */
/*==============================================================*/
create  index JENIS_SIM_DRIVER_FK on DRIVER (
JNS_SIM_ID
);

/*==============================================================*/
/* Table: FLEET                                                 */
/*==============================================================*/
create table FLEET (
   FLEET_ID             INT4                 not null,
   FLEET_JNS_ID         INT4                 null,
   DRIVER_ID            INT4                 null,
   TRANSPORTER_ID       INT4                 null,
   FLEET_NOPOL          VARCHAR(10)          null,
   FLEET_NOPIN          VARCHAR(10)          null,
   THN_PEMBUATAN        VARCHAR(4)           null,
   NO_STNK              VARCHAR(20)          null,
   TGL_EXPIRED_KIR      DATE                 null,
   TGL_EXPIRED_STNK     DATE                 null,
   TGL_EXPIRED_PAJAK    DATE                 null,
   FLAG_BLOKIR          VARCHAR(2)           null,
   FLEET_STATUS         VARCHAR(2)           null,
   VENDOR_GPS           VARCHAR(100)         null,
   EMAI                 VARCHAR(100)         null,
   CREATE_BY            INT4                 null,
   CRETAE_DATE          DATE                 null,
   UPDATE_BY            INT4                 null,
   UPDATE_DATE          DATE                 null,
   DELETE_BY            INT4                 null,
   DELETE_DATE          DATE                 null,
   FLAG_DELETE          VARCHAR(2)           null,
   constraint PK_FLEET primary key (FLEET_ID)
);

comment on table FLEET is
'tabel untuk menyimpan master fleet';

/*==============================================================*/
/* Index: FLEET_PK                                              */
/*==============================================================*/
create unique index FLEET_PK on FLEET (
FLEET_ID
);

/*==============================================================*/
/* Index: FLEET_JENIS_FLEET_FK                                  */
/*==============================================================*/
create  index FLEET_JENIS_FLEET_FK on FLEET (
FLEET_JNS_ID
);

/*==============================================================*/
/* Index: DRIVER_FLEET_FK                                       */
/*==============================================================*/
create  index DRIVER_FLEET_FK on FLEET (
DRIVER_ID
);

/*==============================================================*/
/* Index: M_TRANSPORTER_FLEET_FK                                */
/*==============================================================*/
create  index M_TRANSPORTER_FLEET_FK on FLEET (
TRANSPORTER_ID
);

/*==============================================================*/
/* Table: FLEET_JENIS                                           */
/*==============================================================*/
create table FLEET_JENIS (
   FLEET_JNS_ID         INT4                 not null,
   FLEET_JNS_KODE       VARCHAR(10)          null,
   FLEET_JNS_NAMA       VARCHAR(50)          null,
   FLEET_JNS_TONASE     VARCHAR(20)          null,
   constraint PK_FLEET_JENIS primary key (FLEET_JNS_ID)
);

/*==============================================================*/
/* Index: FLEET_JENIS_PK                                        */
/*==============================================================*/
create unique index FLEET_JENIS_PK on FLEET_JENIS (
FLEET_JNS_ID
);

/*==============================================================*/
/* Table: JENIS_SIM                                             */
/*==============================================================*/
create table JENIS_SIM (
   JNS_SIM_ID           INT4                 not null,
   JNS_SIM_NAMA         VARCHAR(100)         null,
   constraint PK_JENIS_SIM primary key (JNS_SIM_ID)
);

comment on table JENIS_SIM is
'tabel untuk menyimpan data master jensi sim';

/*==============================================================*/
/* Index: JENIS_SIM_PK                                          */
/*==============================================================*/
create unique index JENIS_SIM_PK on JENIS_SIM (
JNS_SIM_ID
);

/*==============================================================*/
/* Table: M_CUSTOMER                                            */
/*==============================================================*/
create table M_CUSTOMER (
   CUSTOMER_ID          INT4                 not null,
   KECAMATAN_ID         INT4                 null,
   CUSTOMER_NAMA        VARCHAR(100)         null,
   CUSTOMER_STATUS      VARCHAR(2)           null,
   CUSTOMER_PIC         VARCHAR(100)         null,
   CUSTOMER_HP          VARCHAR(20)          null,
   CUTOMER_ALAMAT       VARCHAR(256)         null,
   CREATE_BY            INT4                 null,
   CRETAE_DATE          DATE                 null,
   UPDATE_BY            INT4                 null,
   UPDATE_DATE          DATE                 null,
   DELETE_BY            INT4                 null,
   DELETE_DATE          DATE                 null,
   FLAG_DELETE          VARCHAR(2)           null,
   constraint PK_M_CUSTOMER primary key (CUSTOMER_ID)
);

comment on table M_CUSTOMER is
'tabel untuk menampung data master customer';

/*==============================================================*/
/* Index: M_CUSTOMER_PK                                         */
/*==============================================================*/
create unique index M_CUSTOMER_PK on M_CUSTOMER (
CUSTOMER_ID
);

/*==============================================================*/
/* Index: M_KEC___M_CUSTOMER_FK                                 */
/*==============================================================*/
create  index M_KEC___M_CUSTOMER_FK on M_CUSTOMER (
KECAMATAN_ID
);

/*==============================================================*/
/* Table: M_KECAMATAN                                           */
/*==============================================================*/
create table M_KECAMATAN (
   KECAMATAN_ID         INT4                 not null,
   KOTA_ID              INT4                 null,
   KECAMATAN_KODE       VARCHAR(10)          null,
   KECAMATAN_NAMA       VARCHAR(100)         null,
   CREATE_BY            INT4                 null,
   CREATE_DATE          DATE                 null,
   UPDATE_BY            INT4                 null,
   UPDATE_DATE          DATE                 null,
   DELETE_BY            INT4                 null,
   DELETE_DATE          DATE                 null,
   FLAG_DELETE          VARCHAR(2)           null,
   constraint PK_M_KECAMATAN primary key (KECAMATAN_ID)
);

/*==============================================================*/
/* Index: M_KECAMATAN_PK                                        */
/*==============================================================*/
create unique index M_KECAMATAN_PK on M_KECAMATAN (
KECAMATAN_ID
);

/*==============================================================*/
/* Index: M_KOTA___M_KECAMATAN_FK                               */
/*==============================================================*/
create  index M_KOTA___M_KECAMATAN_FK on M_KECAMATAN (
KOTA_ID
);

/*==============================================================*/
/* Table: M_KONVERSI                                            */
/*==============================================================*/
create table M_KONVERSI (
   KONVERSI_ID          INT4                 not null,
   OUM_ID               INT4                 null,
   OUM_KODE_KONVERSI    VARCHAR(10)          null,
   OUM_NAMA_KONVERSI    VARCHAR(100)         null,
   OUM_NILAI_KONVERSI   DECIMAL(10,2)        null,
   KONVERSI_STATUS      VARCHAR(2)           null,
   CRETAE_BY            INT4                 null,
   CREATE_DATE          DATE                 null,
   UPDATE_BY            INT4                 null,
   UPDATE_DATE          DATE                 null,
   DELETE_BY            INT4                 null,
   DELETE_DATE          DATE                 null,
   FLAG_DELETE          VARCHAR(2)           null,
   constraint PK_M_KONVERSI primary key (KONVERSI_ID)
);

/*==============================================================*/
/* Index: M_KONVERSI_PK                                         */
/*==============================================================*/
create unique index M_KONVERSI_PK on M_KONVERSI (
KONVERSI_ID
);

/*==============================================================*/
/* Index: M_OUM_M_KONVERSI_FK                                   */
/*==============================================================*/
create  index M_OUM_M_KONVERSI_FK on M_KONVERSI (
OUM_ID
);

/*==============================================================*/
/* Table: M_KOTA                                                */
/*==============================================================*/
create table M_KOTA (
   KOTA_ID              INT4                 not null,
   PROP_ID              INT4                 null,
   KOTA_KODE            VARCHAR(10)          null,
   KOTA_NAMA            VARCHAR(100)         null,
   CRETAE_BY            INT4                 null,
   CREATE_DATE          DATE                 null,
   UPDATE_BY            INT4                 null,
   UPDATE_DATE          DATE                 null,
   DELETE_BY            INT4                 null,
   DELETE_DATE          DATE                 null,
   FLAG_DELETE          VARCHAR(2)           null,
   constraint PK_M_KOTA primary key (KOTA_ID)
);

/*==============================================================*/
/* Index: M_KOTA_PK                                             */
/*==============================================================*/
create unique index M_KOTA_PK on M_KOTA (
KOTA_ID
);

/*==============================================================*/
/* Index: M_PROPINSI___M_KOTA_FK                                */
/*==============================================================*/
create  index M_PROPINSI___M_KOTA_FK on M_KOTA (
PROP_ID
);

/*==============================================================*/
/* Table: M_LOKASI                                              */
/*==============================================================*/
create table M_LOKASI (
   LOKASI_ID            INT4                 not null,
   KECAMATAN_ID         INT4                 null,
   LOKASI_KODE          VARCHAR(10)          null,
   LOKASI_NAMA          VARCHAR(100)         null,
   IS_PLANT             VARCHAR(2)           null,
   IS_SHIPTO            VARCHAR(2)           null,
   LATITUDE1            VARCHAR(100)         null,
   LONGITUDE1           CHAR(10)             null,
   RADIUS1              CHAR(10)             null,
   LOKASI_PIC           VARCHAR(100)         null,
   LOKASI_HP            VARCHAR(20)          null,
   LOKASI_STATUS        VARCHAR(2)           null,
   LOKASI_ALAMAT        VARCHAR(225)         null,
   CREATE_BY            INT4                 null,
   CREATE_DATE          DATE                 null,
   UPDATE_BY            INT4                 null,
   UPDATE_DATE          DATE                 null,
   DELETE_BY            INT4                 null,
   DELETE_DATE          DATE                 null,
   FLAG_DELETE          VARCHAR(2)           null,
   constraint PK_M_LOKASI primary key (LOKASI_ID)
);

/*==============================================================*/
/* Index: M_LOKASI_PK                                           */
/*==============================================================*/
create unique index M_LOKASI_PK on M_LOKASI (
LOKASI_ID
);

/*==============================================================*/
/* Index: M_KECAMATAN_M_LOKASI_FK                               */
/*==============================================================*/
create  index M_KECAMATAN_M_LOKASI_FK on M_LOKASI (
KECAMATAN_ID
);

/*==============================================================*/
/* Table: M_MATERIAL                                            */
/*==============================================================*/
create table M_MATERIAL (
   MATERIAL_ID          INT4                 not null,
   OUM_ID               INT4                 null,
   MATERIAL_KODE        VARCHAR(10)          null,
   MATERIAL_NAMA        VARCHAR(100)         null,
   MATERIAL_STATUS      VARCHAR(2)           null,
   CRETAE_BY            INT4                 null,
   CREATE_DATE          DATE                 null,
   UPDATE_BY            INT4                 null,
   UPDATE_DATE          DATE                 null,
   DELETE_BY            INT4                 null,
   DELETE_DATE          DATE                 null,
   FLAG_DELETE          VARCHAR(2)           null,
   constraint PK_M_MATERIAL primary key (MATERIAL_ID)
);

comment on table M_MATERIAL is
'Tabel untuk menyimpan master material';

/*==============================================================*/
/* Index: M_MATERIAL_PK                                         */
/*==============================================================*/
create unique index M_MATERIAL_PK on M_MATERIAL (
MATERIAL_ID
);

/*==============================================================*/
/* Index: M_OUM_M_MATERIAL_FK                                   */
/*==============================================================*/
create  index M_OUM_M_MATERIAL_FK on M_MATERIAL (
OUM_ID
);

/*==============================================================*/
/* Table: M_OUM                                                 */
/*==============================================================*/
create table M_OUM (
   OUM_ID               INT4                 not null,
   OUM_KODE             VARCHAR(10)          null,
   OUM_NAMA             VARCHAR(100)         null,
   OUM_STATUS           VARCHAR(2)           null,
   CRETAE_BY            INT4                 null,
   CREATE_DATE          DATE                 null,
   UPDATE_BY            INT4                 null,
   UPDATE_DATE          DATE                 null,
   DELETE_BY            INT4                 null,
   DELETE_DATE          DATE                 null,
   FLAG_DELETE          VARCHAR(2)           null,
   constraint PK_M_OUM primary key (OUM_ID)
);

comment on table M_OUM is
'Tabel ini digunakan menyimpan satuan';

/*==============================================================*/
/* Index: M_OUM_PK                                              */
/*==============================================================*/
create unique index M_OUM_PK on M_OUM (
OUM_ID
);

/*==============================================================*/
/* Table: M_PROPINSI                                            */
/*==============================================================*/
create table M_PROPINSI (
   PROP_ID              INT4                 not null,
   PROP_KODE            VARCHAR(10)          null,
   PROP_NAMA            VARCHAR(100)         null,
   CRETAE_BY            INT4                 null,
   CREATE_DATE          DATE                 null,
   UPDATE_BY            INT4                 null,
   UPDATE_DATE          DATE                 null,
   DELETE_BY            INT4                 null,
   DELETE_DATE          DATE                 null,
   FLAG_DELETE          VARCHAR(2)           null,
   constraint PK_M_PROPINSI primary key (PROP_ID)
);

/*==============================================================*/
/* Index: M_PROPINSI_PK                                         */
/*==============================================================*/
create unique index M_PROPINSI_PK on M_PROPINSI (
PROP_ID
);

/*==============================================================*/
/* Table: M_TRANPORTER                                          */
/*==============================================================*/
create table M_TRANPORTER (
   TRANSPORTER_ID       INT4                 not null,
   TRANSPORTER_NAMA     VARCHAR(100)         null,
   TRANSPORTER_PIC      VARCHAR(100)         null,
   TRANSPORTER_HP       VARCHAR(20)          null,
   TRANSPORTER_STATUS   VARCHAR(2)           null,
   CREATE_BY            INT4                 null,
   CRETAE_DATE          DATE                 null,
   UPDATE_BY            INT4                 null,
   UPDATE_DATE          DATE                 null,
   DELETE_BY            INT4                 null,
   DELETE_DATE          DATE                 null,
   FLAG_DELETE          VARCHAR(2)           null,
   constraint PK_M_TRANPORTER primary key (TRANSPORTER_ID)
);

/*==============================================================*/
/* Index: M_TRANPORTER_PK                                       */
/*==============================================================*/
create unique index M_TRANPORTER_PK on M_TRANPORTER (
TRANSPORTER_ID
);

/*==============================================================*/
/* Table: M_TYPE                                                */
/*==============================================================*/
create table M_TYPE (
   TYPE_ID              INT4                 not null,
   TYPE_KODE            VARCHAR(10)          null,
   TYPE_NAMA            VARCHAR(100)         null,
   TYPE_STATUS          VARCHAR(2)           null,
   CREATE_BY            INT4                 null,
   CRETAE_DATE          DATE                 null,
   UPDATE_BY            INT4                 null,
   UPDATE_DATE          DATE                 null,
   DELETE_BY            INT4                 null,
   DELETE_DATE          DATE                 null,
   FLAG_DELETE          VARCHAR(2)           null,
   constraint PK_M_TYPE primary key (TYPE_ID)
);

comment on table M_TYPE is
'Tabel untuk menampung type Order';

/*==============================================================*/
/* Index: M_TYPE_PK                                             */
/*==============================================================*/
create unique index M_TYPE_PK on M_TYPE (
TYPE_ID
);

/*==============================================================*/
/* Table: "ORDER"                                               */
/*==============================================================*/
create table "ORDER" (
   ORDER_ID             INT4                 not null,
   CUSTOMER_ID          INT4                 null,
   MATERIAL_ID          INT4                 null,
   ORDER_DATE           DATE                 null,
   ORDER_NUMBER         VARCHAR(50)          null,
   TGL_KIRIM            DATE                 null,
   ORDER_PLANT          INT4                 null,
   ORDER_SHIPTO         INT4                 null,
   TYPE_ID              INT4                 null,
   ORDER_QTY            DECIMAL(10,2)        null,
   ORDER_STATUS         VARCHAR(100)         null,
   CRETAE_BY            INT4                 null,
   CREATE_DATE          DATE                 null,
   UPDATE_BY            INT4                 null,
   UPDATE_DATE          DATE                 null,
   DELETE_BY            INT4                 null,
   DELETE_DATE          DATE                 null,
   FLAG_DELETE          VARCHAR(2)           null,
   constraint PK_ORDER primary key (ORDER_ID)
);

comment on table "ORDER" is
'Tabel untuk menyimpan data master order';

/*==============================================================*/
/* Index: ORDER_PK                                              */
/*==============================================================*/
create unique index ORDER_PK on "ORDER" (
ORDER_ID
);

/*==============================================================*/
/* Index: M_CUSTOMER_ORDER_FK                                   */
/*==============================================================*/
create  index M_CUSTOMER_ORDER_FK on "ORDER" (
CUSTOMER_ID
);

/*==============================================================*/
/* Index: M_MATERIAL_ORDER_FK                                   */
/*==============================================================*/
create  index M_MATERIAL_ORDER_FK on "ORDER" (
MATERIAL_ID
);

/*==============================================================*/
/* Index: M_LOKASI_ORDER_1_FK                                   */
/*==============================================================*/
create  index M_LOKASI_ORDER_1_FK on "ORDER" (
ORDER_PLANT
);

/*==============================================================*/
/* Index: M_TYPE_ORDER_FK                                       */
/*==============================================================*/
create  index M_TYPE_ORDER_FK on "ORDER" (
TYPE_ID
);

/*==============================================================*/
/* Table: SHIPMENT                                              */
/*==============================================================*/
create table SHIPMENT (
   SHIPMENT_ID          INT4                 not null,
   ORDER_ID             INT4                 null,
   SHIPMENT_NUMBER      VARCHAR(100)         null,
   SHIPMENT_DATE        DATE                 null,
   SHIPMENT_PLANT       INT4                 null,
   SHIPMENT_SHIPTO      INT4                 null,
   DRIVER_ID            INT4                 null,
   FLEET_ID             INT4                 null,
   SHIPMENT_STATUS      VARCHAR(100)         null,
   QTY_MUAT             DECIMAL(10,2)        null,
   QTY_BONGKAR          DECIMAL(10,2)        null,
   STD_WAKTU            VARCHAR(20)          null,
   REAL_PERJALANAN      DECIMAL(10,2)        null,
   TGL_KEDATANGAN_PLANT DATE                 null,
   TGL_KELUAR_PLANT     DATE                 null,
   TGL_KEDATANGAN_SHIPTO DATE                 null,
   CREATE_BY            INT4                 null,
   CRETAE_DATE          DATE                 null,
   UPDATE_BY            INT4                 null,
   UPDATE_DATE          DATE                 null,
   DELETE_BY            INT4                 null,
   DELETE_DATE          DATE                 null,
   FLAG_DELETE          VARCHAR(2)           null,
   constraint PK_SHIPMENT primary key (SHIPMENT_ID)
);

comment on table SHIPMENT is
'Tabel ini digunakan untuk menampung data transaksi shipment';

/*==============================================================*/
/* Index: SHIPMENT_PK                                           */
/*==============================================================*/
create unique index SHIPMENT_PK on SHIPMENT (
SHIPMENT_ID
);

/*==============================================================*/
/* Index: ORDER_SHIPMENT_FK                                     */
/*==============================================================*/
create  index ORDER_SHIPMENT_FK on SHIPMENT (
ORDER_ID
);

/*==============================================================*/
/* Index: M_LOKASI_SHIPMENT_1_FK                                */
/*==============================================================*/
create  index M_LOKASI_SHIPMENT_1_FK on SHIPMENT (
SHIPMENT_PLANT
);

/*==============================================================*/
/* Index: DRIVER_SHIPMENT_FK                                    */
/*==============================================================*/
create  index DRIVER_SHIPMENT_FK on SHIPMENT (
DRIVER_ID
);

/*==============================================================*/
/* Index: FLEET_FLEET_FK                                        */
/*==============================================================*/
create  index FLEET_FLEET_FK on SHIPMENT (
FLEET_ID
);

alter table DRIVER
   add constraint FK_DRIVER_JENIS_SIM_JENIS_SI foreign key (JNS_SIM_ID)
      references JENIS_SIM (JNS_SIM_ID)
      on delete restrict on update restrict;

alter table DRIVER
   add constraint FK_DRIVER_M_TRANSPO_M_TRANPO foreign key (TRANSPORTER_ID)
      references M_TRANPORTER (TRANSPORTER_ID)
      on delete restrict on update restrict;

alter table FLEET
   add constraint FK_FLEET_DRIVER_FL_DRIVER foreign key (DRIVER_ID)
      references DRIVER (DRIVER_ID)
      on delete restrict on update restrict;

alter table FLEET
   add constraint FK_FLEET_FLEET_JEN_FLEET_JE foreign key (FLEET_JNS_ID)
      references FLEET_JENIS (FLEET_JNS_ID)
      on delete restrict on update restrict;

alter table FLEET
   add constraint FK_FLEET_M_TRANSPO_M_TRANPO foreign key (TRANSPORTER_ID)
      references M_TRANPORTER (TRANSPORTER_ID)
      on delete restrict on update restrict;

alter table M_CUSTOMER
   add constraint FK_M_CUSTOM_M_KEC___M_M_KECAMA foreign key (KECAMATAN_ID)
      references M_KECAMATAN (KECAMATAN_ID)
      on delete restrict on update restrict;

alter table M_KECAMATAN
   add constraint FK_M_KECAMA_M_KOTA____M_KOTA foreign key (KOTA_ID)
      references M_KOTA (KOTA_ID)
      on delete restrict on update restrict;

alter table M_KONVERSI
   add constraint FK_M_KONVER_M_OUM_M_K_M_OUM foreign key (OUM_ID)
      references M_OUM (OUM_ID)
      on delete restrict on update restrict;

alter table M_KOTA
   add constraint FK_M_KOTA_M_PROPINS_M_PROPIN foreign key (PROP_ID)
      references M_PROPINSI (PROP_ID)
      on delete restrict on update restrict;

alter table M_LOKASI
   add constraint FK_M_LOKASI_M_KECAMAT_M_KECAMA foreign key (KECAMATAN_ID)
      references M_KECAMATAN (KECAMATAN_ID)
      on delete restrict on update restrict;

alter table M_MATERIAL
   add constraint FK_M_MATERI_M_OUM_M_M_M_OUM foreign key (OUM_ID)
      references M_OUM (OUM_ID)
      on delete restrict on update restrict;

alter table "ORDER"
   add constraint FK_ORDER_M_CUSTOME_M_CUSTOM foreign key (CUSTOMER_ID)
      references M_CUSTOMER (CUSTOMER_ID)
      on delete restrict on update restrict;

alter table "ORDER"
   add constraint FK_ORDER_M_LOKASI__M_LOKASI foreign key (ORDER_PLANT)
      references M_LOKASI (LOKASI_ID)
      on delete restrict on update restrict;

alter table "ORDER"
   add constraint FK_ORDER_M_MATERIA_M_MATERI foreign key (MATERIAL_ID)
      references M_MATERIAL (MATERIAL_ID)
      on delete restrict on update restrict;

alter table "ORDER"
   add constraint FK_ORDER_M_TYPE_OR_M_TYPE foreign key (TYPE_ID)
      references M_TYPE (TYPE_ID)
      on delete restrict on update restrict;

alter table SHIPMENT
   add constraint FK_SHIPMENT_DRIVER_SH_DRIVER foreign key (DRIVER_ID)
      references DRIVER (DRIVER_ID)
      on delete restrict on update restrict;

alter table SHIPMENT
   add constraint FK_SHIPMENT_FLEET_FLE_FLEET foreign key (FLEET_ID)
      references FLEET (FLEET_ID)
      on delete restrict on update restrict;

alter table SHIPMENT
   add constraint FK_SHIPMENT_M_LOKASI__M_LOKASI foreign key (SHIPMENT_PLANT)
      references M_LOKASI (LOKASI_ID)
      on delete restrict on update restrict;

alter table SHIPMENT
   add constraint FK_SHIPMENT_ORDER_SHI_ORDER foreign key (ORDER_ID)
      references "ORDER" (ORDER_ID)
      on delete restrict on update restrict;

