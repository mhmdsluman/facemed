<?php

namespace Database\Seeders;

use App\Models\Specialty;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JobRoleSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('job_roles')->delete();

        $addRoles = function (string $specialtyName, array $roles) {
            $specialty = Specialty::where('name', $specialtyName)->first();

            if (!$specialty) {
                // This warning should not appear now
                echo "Warning: Specialty '{$specialtyName}' not found. Skipping roles.\n";
                return;
            }

            $roleData = [];
            foreach ($roles as $role) {
                $roleData[] = ['name' => $role, 'specialty_id' => $specialty->id];
            }

            DB::table('job_roles')->insert($roleData);
        };

        // ========== Populate Roles for Each Specialty ==========

        $addRoles('General Medicine', ['General Practitioner (GP)','Family Physician','Internal Medicine Physician','Hospitalist','Emergency Medicine Physician','Pediatrician','Geriatrician','Palliative Medicine Physician','Hospice Physician','Sports Medicine Physician','Occupational Medicine Physician','Preventive Medicine Physician','Consultant Physician','Outpatient Clinic Physician','Primary Care Physician','Walk-in Clinic Physician']);
        $addRoles('Cardiology', ['Cardiologist','Interventional Cardiologist','Electrophysiologist','Cardiac Care Nurse','Cardiac Sonographer / Echocardiographer','Cardiovascular Technologist','Heart Failure Specialist','Structural Heart Specialist','Cardiac Rehabilitation Specialist','Congenital Heart Disease Specialist']);
        $addRoles('Surgery', ['General Surgeon','Neurosurgeon','Orthopedic Surgeon','Trauma Surgeon','Vascular Surgeon','Cardiothoracic Surgeon','Plastic Surgeon','Colorectal Surgeon','ENT Surgeon (Otolaryngologist)','Ophthalmologist','Urologist','Pediatric Surgeon','Transplant Surgeon','Surgical First Assistant','Minimally Invasive Surgeon','Bariatric Surgeon','Surgical Oncologist']);
        $addRoles('Nursing & Midwifery', ['Registered Nurse (RN)','Licensed Practical Nurse (LPN/LVN)','Nurse Practitioner (NP)','Clinical Nurse Specialist (CNS)','Certified Nurse Midwife (CNM)','Nurse Manager','Chief Nursing Officer (CNO)','Critical Care Nurse / ICU Nurse','Emergency Department Nurse / ED Nurse','Operating Room Nurse / Scrub Nurse','Oncology Nurse','Pediatric Nurse','Neonatal Intensive Care Nurse (NICU Nurse)','Public Health Nurse','Home Health Nurse','Psychiatric/Mental Health Nurse','Infection Control Nurse','Nurse Educator','Nurse Researcher','Community Health Nurse','School Nurse','Dialysis Nurse','Ambulatory Care Nurse','Perioperative Nurse']);
        $addRoles('Dentistry & Oral Health', ['Dentist / General Dentist','Orthodontist','Endodontist','Periodontist','Oral & Maxillofacial Surgeon','Pediatric Dentist (Pedodontist)','Prosthodontist','Dental Hygienist','Dental Assistant','Dental Technician','Dental Practice Manager','Dental Therapist','Oral Health Therapist']);
        $addRoles('Medical Laboratory', ['Medical Laboratory Scientist (MLS/CLS)','Medical Laboratory Technician (MLT)','Pathology Assistant','Phlebotomist','Histotechnologist / Histologist','Cytotechnologist','Laboratory Manager / Supervisor','Hematology Technologist / Specialist','Microbiology Technologist / Specialist','Clinical Chemistry Technologist / Specialist','Blood Bank / Transfusion Specialist','Molecular Diagnostics Technologist','Lab Quality Assurance Specialist','Laboratory Information Systems (LIS) Analyst','Clinical Microbiologist (scientist)','Specimen Reception Technician','Point-of-Care Testing Coordinator','Molecular Pathologist (lab-affiliated)']);
        $addRoles('Pharmacy', ['Hospital Pharmacist','Community Pharmacist','Clinical Pharmacist','Oncology Pharmacist','Nuclear Pharmacist','Pharmacy Technician','Pharmacy Manager','Director of Pharmacy','Pharmacovigilance Officer','Medication Safety Officer','Compounding Pharmacist','Clinical Trials Pharmacist','Pharmacy Informatics Specialist']);
        $addRoles('Neurology', ['Neurologist','Sleep Medicine Physician','Clinical Neurophysiology Technologist','Stroke Specialist','Epileptologist','Movement Disorders Specialist','Neurocritical Care Physician']);
        $addRoles('Genetics & Molecular Diagnostics', ['Clinical Geneticist','Medical Geneticist','Genetic Counselor','Molecular Biologist (Clinical)','Genetic Technologist','Clinical Cytogeneticist','Genomics Specialist','NGS Specialist (Next-Generation Sequencing)']);
        $addRoles('Mental & Behavioral Health', ['Psychiatrist','Child & Adolescent Psychiatrist','Clinical Psychologist','Neuropsychologist','Psychotherapist','Addiction Counselor / Substance Abuse Counselor','Clinical Social Worker (Mental Health)','Marriage and Family Therapist (MFT)','Behavioral Health Nurse','Mental Health Program Manager','Crisis Intervention Specialist']);
        $addRoles('Allied Health & Therapies', ['Physiotherapist / Physical Therapist (PT)','Occupational Therapist (OT)','Speech and Language Therapist (SLP)','Respiratory Therapist','Radiographer / Radiologic Technologist','Sonographer / Ultrasound Technician','MRI Technologist','CT Technologist','Radiation Therapist','Dietitian / Registered Dietitian (RD)','Podiatrist / Chiropodist','Audiologist','Paramedic','Emergency Medical Technician (EMT)','Clinical Perfusionist','Exercise Physiologist','Rehabilitation Assistant','Lymphedema Therapist']);
        $addRoles('Emergency Medicine', ['Emergency Physician','Triage Nurse','Trauma Team Leader','Emergency Medical Services (EMS) Physician','Prehospital Care Physician','Flight Paramedic','Resuscitation Officer','Emergency Department Consultant']);
        $addRoles('Intensive Care / Critical Care', ['Intensivist / Critical Care Physician','Critical Care Nurse','ICU Consultant','Clinical Perfusionist (ICU support)','Respiratory Care Practitioner (ICU)','ECMO Specialist']);
        $addRoles('Radiology & Imaging', ['Radiologist','Interventional Radiologist','Diagnostic Radiographer','Interventional Radiology Technologist','Mammography Technologist','Bone Densitometry (DEXA) Technologist','PACS Administrator','Radiology Nurse','Radiology Information System (RIS) Analyst','Nuclear Medicine Technologist']);
        $addRoles('Oncology', ['Medical Oncologist','Radiation Oncologist','Oncology Nurse','Medical Oncology Pharmacist','Clinical Oncologist','Oncology Research Nurse','Haematology-Oncology Specialist','Oncology Clinical Trials Coordinator']);
        $addRoles('Obstetrics & Gynecology', ['Obstetrician–Gynecologist (OB/GYN)','Maternal-Fetal Medicine Specialist','Reproductive Endocrinologist / Infertility Specialist','Antenatal Clinic Nurse','Labor & Delivery Nurse','Midwife (hospital)','Gynecologic Oncologist','Family Planning Specialist']);
        $addRoles('Anesthesiology & Pain', ['Anesthesiologist','CRNA / Nurse Anesthetist','Anaesthesia Technician','Pain Medicine Specialist','Regional Anaesthesia Specialist','Perioperative Pain Nurse']);
        $addRoles('Ophthalmology', ['Ophthalmologist','Ophthalmic Nurse','Ophthalmic Technician','Retinal Specialist','Glaucoma Specialist','Oculoplastic Surgeon','Optometrist']);
        $addRoles('ENT / Audiology', ['Otolaryngologist (ENT Surgeon)','ENT Nurse','Audiologist','Vestibular Therapist','ENT Specialist Surgeon']);
        $addRoles('Orthopedics & Sports Medicine', ['Orthopedic Surgeon','Sports Medicine Physician','Arthroplasty Specialist','Fracture Clinic Specialist','Hand Surgeon','Foot and Ankle Specialist','Sports Physiotherapist']);
        $addRoles('Public Health & Epidemiology', ['Public Health Officer','Epidemiologist','Field Epidemiologist','Disease Surveillance Officer','Health Promotion Specialist','Immunization Coordinator','Environmental Health Officer','Community Health Worker','Global Health Specialist']);
        $addRoles('Health Administration & Management', ['Chief Executive Officer (CEO) - Hospital','Chief Medical Officer (CMO)','Chief Nursing Officer (CNO)','Chief Operating Officer (COO)','Hospital Administrator','Medical Director','Clinic Manager','Health Services Manager','Department Head / Clinical Director','Revenue Cycle Manager','Medical Records Manager','Patient Experience Manager']);
        $addRoles('Health IT & Informatics', ['Clinical Informaticist','EHR/EMR Specialist','Health Data Analyst','Clinical Data Manager','PACS Administrator (imaging)','Telemedicine Coordinator','Health IT Support Technician','Healthcare UX Designer','Bioinformatician (clinical)']);
        $addRoles('Clinical Research & Trials', ['Principal Investigator (PI)','Clinical Research Coordinator (CRC)','Clinical Research Associate (CRA)','Research Nurse','Clinical Trial Manager','Regulatory Affairs Specialist','Ethics / IRB Coordinator','Data Safety Monitoring Board Member','Biostatistician']);
        $addRoles('Quality, Safety & Compliance', ['Quality Improvement (QI) Manager','Patient Safety Officer','Infection Prevention & Control (IPC) Specialist','Clinical Governance Lead','Accreditation Coordinator','Risk Manager','Compliance Officer (healthcare)','Clinical Audit Manager']);
        $addRoles('Support, Sterile Services & Facilities', ['Medical Assistant (MA)','Clinical Support Worker','Ward Clerk / Ward Secretary','Health Care Assistant (HCA) / Nursing Assistant','Porter / Orderly','Sterile Processing Technician (CSSD)','Biomedical Equipment Technician (BMET)','Facilities Manager (hospital)','Housekeeping / Environmental Services','Patient Transporter','Medical Photographer','Medical Interpreter / Translator']);
        $addRoles('Supply Chain & Procurement', ['Medical Procurement Officer','Supply Chain Manager - Hospital','Sterile Supplies Coordinator','Pharmaceutical Buyer','Inventory Control Specialist']);
        $addRoles('Rehabilitation & Long-term Care', ['Rehabilitation Physician (Physiatrist)','Rehabilitation Nurse','Occupational Therapy Assistant','Home Health Aide','Nursing Home Administrator','Long-Term Care Nurse','Geriatric Care Manager','Dementia Care Specialist']);
        $addRoles('Medical Education & Training', ['Medical School Lecturer','Clinical Skills Instructor','Simulation Trainer','Residency Program Director','Fellowship Program Director','Continuing Medical Education (CME) Coordinator','Clinical Educator / Practice Educator']);
        $addRoles('Forensic & Legal Medicine', ['Forensic Pathologist','Forensic Nurse Examiner (SANE)','Medical Examiner / Coroner (physician)','Forensic Toxicologist','Medical Legal Consultant','Expert Witness (medical)']);
        $addRoles('Complementary & Traditional Medicine', ['Acupuncturist','Chiropractor','Osteopath','Naturopath / Naturopathic Doctor','Traditional Medicine Practitioner','Herbalist','Integrative Medicine Specialist']);
        $addRoles('Veterinary & One-Health', ['Veterinarian','Veterinary Nurse / Technician','Veterinary Pathologist','Animal Health Officer','Veterinary Epidemiologist']);
        $addRoles('Industry, Pharma & Medical Devices', ['Medical Affairs Director','Medical Science Liaison (MSL)','Medical Advisor - Pharma','Clinical Operations Director','Regulatory Medical Officer (industry)','Medical Communications Specialist','Product Manager - Medical Devices','Clinical Project Manager - Pharma/Biotech','Medical Sales Representative']);
        $addRoles('Laboratory Specializations & Diagnostics', ['Toxicologist','Forensic Toxicologist','Flow Cytometry Specialist','Proteomics Scientist (clinical)','Mass Spectrometry Specialist (clinical)','Cytogenetics Analyst','Genomics Technician','Next-Generation Sequencing (NGS) Specialist']);
        $addRoles('Case Management, Social Work & Counseling', ['Medical Social Worker','Case Manager','Discharge Coordinator','Patient Navigator','Rehabilitation Counselor','Health Coach','Peer Support Worker']);
        $addRoles('Specialty Programs & Public Health Clinics', ['HIV Program Manager','TB Program Coordinator','Malaria Program Officer','Maternal & Child Health Coordinator','Antenatal Clinic Nurse','Family Planning Counselor']);
    }
}
