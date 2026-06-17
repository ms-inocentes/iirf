-- ============================================================
-- IIRF Database Schema
-- Generated to match provided ERD images exactly
-- ============================================================

CREATE DATABASE IF NOT EXISTS iirf;
USE iirf;

-- ------------------------------------------------------------
-- STUDENTS
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS student (
    StudentID            VARCHAR(8)     NOT NULL,
    Date                 DATE           NULL,
    Name                 VARCHAR(30)    NOT NULL,
    Gender                CHAR(1)        NOT NULL,        -- M, F, O
    Age                   INT            NOT NULL,        -- >16
    CivilStatus           CHAR(2)        NULL,            -- S, M, W, SE
    Course                VARCHAR(10)    NOT NULL,
    Year                  INT            NOT NULL,        -- 1,2,3,4,5
    Section                VARCHAR(2)     NOT NULL,
    Religion               VARCHAR(50)    NULL,
    Birthdate              DATE           NULL,
    Birthplace             VARCHAR(20)    NULL,
    Height_m               INT            NULL,
    Weight_kg              INT            NULL,
    CityAddress             VARCHAR(30)    NULL,
    ProvincialAddress       VARCHAR(30)    NULL,
    EmailAddress            VARCHAR(50)    NOT NULL,
    MobileNum                VARCHAR(11)    NOT NULL,
    TelephoneNum             VARCHAR(10)    NULL,
    HSGenAve                  DECIMAL(5,2)   NULL,
    FinancesSchool             CHAR(10)       NULL,        -- P, Sp, B, S, Sch, R, WS
    EC_Name                     VARCHAR(30)    NOT NULL,
    EC_Address                   VARCHAR(50)    NULL,
    EC_Relationship               CHAR(15)       NULL,
    EC_ContactNum                  VARCHAR(11)    NOT NULL,
    NatureOfSchooling                CHAR(11)       NULL,    -- I, C
    Parents_MaritalRS                 VARCHAR(20)    NULL,    -- MS,NL,SP,MSE,O
    NoOfSiblings                       INT            NULL,
    OrdinalPosition                     VARCHAR(4)     NULL,
    NoOfSiblingsEmployed                 INT            NULL,
    SiblingsSupportFam                    CHAR(3)        NULL, -- Yes, No
    SiblingsSupportStudies                 CHAR(3)        NULL, -- Yes, No
    SiblingsSupportOwnFam                   CHAR(3)        NULL, -- Yes, No
    WeeklyAllowance                          DECIMAL(5,2)   NULL,
    TotalMonthlyIncome                        DECIMAL(6,2)   NULL,
    QuietPlaceToStudy                          CHAR(3)        NULL, -- Yes, No
    ShareRoom                                   CHAR(3)        NULL, -- Yes, No
    ShareRoomWith                                VARCHAR(10)    NULL,
    ResidenceWhileStudying                        VARCHAR(20)    NULL,
    VisionProb                                     CHAR(3)        NOT NULL, -- Yes, No
    HearingProb                                     CHAR(3)        NOT NULL, -- Yes, No
    SpeechProb                                       CHAR(3)        NOT NULL, -- Yes, No
    GenHealthProb                                     CHAR(3)        NOT NULL, -- Yes, No
    PRIMARY KEY (StudentID)
);

-- ------------------------------------------------------------
-- EDU_BACKGROUND  (multiple rows per student: Elementary, HS, etc.)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS edu_background (
    StudentID        VARCHAR(8)   NOT NULL,
    Record_ID        INT          NOT NULL AUTO_INCREMENT,
    Level            VARCHAR(20)  NOT NULL,   -- PE, E, HS, V, C
    School_Graduated VARCHAR(50)  NOT NULL,
    School_Address   VARCHAR(50)  NULL,
    Sector           CHAR(7)      NULL,       -- Public, Private
    YearGraduated    INT          NOT NULL,
    PRIMARY KEY (Record_ID),
    KEY (StudentID),
    CONSTRAINT fk_edu_student FOREIGN KEY (StudentID) REFERENCES student(StudentID)
        ON DELETE CASCADE ON UPDATE CASCADE
);

-- ------------------------------------------------------------
-- PARENTS  (one row per parent: Father, Mother)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS parents (
    StudentID             VARCHAR(8)   NOT NULL,
    Parents_ID             INT          NOT NULL AUTO_INCREMENT,
    Parents_Name             VARCHAR(30)  NOT NULL,
    Relationship               CHAR(6)      NULL,   -- Father, Mother
    Parents_Age                 INT          NULL,
    Parents_EducAttainment       VARCHAR(15)  NULL,
    Parents_Occupation             VARCHAR(20)  NULL,
    Parents_VitalStatus             CHAR(8)      NULL,  -- Living, Deceased
    PRIMARY KEY (Parents_ID),
    KEY (StudentID),
    CONSTRAINT fk_parents_student FOREIGN KEY (StudentID) REFERENCES student(StudentID)
        ON DELETE CASCADE ON UPDATE CASCADE
);

-- ------------------------------------------------------------
-- MED_CONSULTATIONS
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS med_consultations (
    StudentID        VARCHAR(8)   NOT NULL,
    Consult_ID       INT          NOT NULL AUTO_INCREMENT,
    PrevConsult      CHAR(15)     NULL,   -- PC, PT, C
    ConsultDate      DATE         NULL,
    ConsultPurpose   VARCHAR(20)  NULL,
    PRIMARY KEY (Consult_ID),
    KEY (StudentID),
    CONSTRAINT fk_med_student FOREIGN KEY (StudentID) REFERENCES student(StudentID)
        ON DELETE CASCADE ON UPDATE CASCADE
);

-- ------------------------------------------------------------
-- TESTS  (lookup table of test names/descriptions)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS tests (
    TestName   VARCHAR(10)  NOT NULL,
    TestDesc   VARCHAR(50)  NULL,
    PRIMARY KEY (TestName)
);

-- ------------------------------------------------------------
-- TEST_RESULTS  (one row per student per test taken)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS test_results (
    StudentID       VARCHAR(8)   NOT NULL,
    TestName        VARCHAR(10)  NOT NULL,
    TestDate        DATE         NULL,
    RawScore        INT          NULL,    -- <=100
    PercentileRank  INT          NULL,    -- <=100
    PRIMARY KEY (StudentID, TestName),
    CONSTRAINT fk_testresults_student FOREIGN KEY (StudentID) REFERENCES student(StudentID)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_testresults_test FOREIGN KEY (TestName) REFERENCES tests(TestName)
        ON DELETE RESTRICT ON UPDATE CASCADE
);
