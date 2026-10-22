<?php

namespace Database\Seeders;

use App\Models\Person;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Every seeded record points at the generic avatar until a real photo is
     * uploaded through the admin people form.
     */
    private const PLACEHOLDER_IMAGE = 'images/placeholder-person.png';

    /**
     * Sections of the source list, used to group people on the home page.
     */
    private const GROUP_CS = 'Computer Science and ICT';
    private const GROUP_MATH = 'Math and General Education';
    private const GROUP_ADMIN = 'Administration & Coordinators';
    private const GROUP_SECURITY = 'Security Guards';

    /**
     * Earlier sample records that used invented names. They are removed so the
     * directory only shows the real campus roster.
     */
    private const LEGACY_SAMPLE_NAMES = [
        'Maria L. Santos',
        'Juan D. Reyes',
        'Ana P. Garcia',
        'Ramon C. Cruz',
        'Liza M. Flores',
        'Carlo B. Mendoza',
        'Rosa M. Villanueva',
        'Edwin A. Ramos',
        'Gloria T. Dizon',
        'Mark J. Bautista',
    ];

    /**
     * Roster from "SorSU Bulan Campus: Active Faculty and Staff" (compiled
     * October 21, 2026): category, group, name, role.
     */
    private const ROSTER = [
        // Computer Science and ICT
        ['professor', self::GROUP_CS, 'Rey C. Rodrigueza, PhD', 'Former CICT Dean. CS 212 Introduction to Computational Science, CS 121 Discrete Structures 2. Adviser of 2nd Best CS Thesis 2025 (Bus Tracker)'],
        ['professor', self::GROUP_CS, 'Ruel Grafia', 'Acting CICT Dean. Former BSIT Program Chair'],
        ['professor', self::GROUP_CS, 'Mark Anthony D. Dipad, MIT', 'CC 102 Fundamentals of Programming, CC 103 Intermediate Programming. Faculty Organization President (as of May 2024)'],
        ['professor', self::GROUP_CS, 'Jonel B. Prado, MIT', 'CC 104 Data Structures and Algorithms, CS 221 Algorithms and Complexity, CS 311 Automata Theory and Formal Languages. BesMART co-author'],
        ['professor', self::GROUP_CS, 'Noemi D. Dioneda, MIT', 'CC 101 Introduction to Computing, CC 105 Information Management. Adviser of Best CS Thesis 2025 (SPENDWISE). BesMART co-author'],
        ['professor', self::GROUP_CS, 'Jason Paul L. Glina, MIT', 'CS 222 Human-Computer Interaction, CS Free Elective'],
        ['professor', self::GROUP_CS, 'Ceilo Gabotero', 'CC 106a Applications Development and Emerging Technologies 1'],
        ['professor', self::GROUP_CS, 'Ailen S. Laguda', 'CS 313 Software Engineering 1'],
        ['professor', self::GROUP_CS, 'Mark Luis L. Enteria', 'CS 211 Object-Oriented Programming'],
        ['professor', self::GROUP_CS, 'Adam M. Monreal', 'College of ICT Core Faculty Member'],
        ['professor', self::GROUP_CS, 'Zoren F. Madridano', 'BS Information Technology Core Faculty Member'],
        ['professor', self::GROUP_CS, 'Aldin D. Labo, MaMathEd', '3rd Best Research Paper, Jan 2025 (Number Theory learning material). S4C adviser (AY 2023-2024)'],
        ['professor', self::GROUP_CS, 'Jay Rivera, MIS', 'Computing Society adviser (AY 2023-2024)'],
        ['professor', self::GROUP_CS, 'Richard G. Rabulan, MIT', 'KAAGAPAY-NSTP adviser (AY 2023-2024)'],
        ['professor', self::GROUP_CS, 'Homer G. Fuentes', 'Adviser of Best BSIS Capstone 2025'],
        ['professor', self::GROUP_CS, 'John Mark D. Gabrentina', 'Adviser of 2nd Best BSIS Capstone 2025'],
        ['professor', self::GROUP_CS, 'Auldrie Anne C. Escobal', 'Adviser of Best BSIT Capstone 2025'],
        ['professor', self::GROUP_CS, 'Anthony S. Gacis', 'Adviser of 2nd Best BSIT Capstone 2025'],
        ['professor', self::GROUP_CS, 'Nestor Lasala Jr.', 'BesMART co-author (Best Research Paper, Jan 2025). Assumed faculty'],
        ['professor', self::GROUP_CS, 'Jhonner Ricafort', 'BesMART co-author (Best Research Paper, Jan 2025). Assumed faculty'],

        // Math and General Education
        ['professor', self::GROUP_MATH, 'Jade Nicholas M. Fabella', 'CSMath 1, 2 and 3, CS 121 Discrete Structures 2'],
        ['professor', self::GROUP_MATH, 'Adrian L. Lobrin', 'CS 111 Discrete Structures 1, GEC 4 Mathematics in the Modern World'],
        ['professor', self::GROUP_MATH, 'Mary Rose Gil Ebdani', 'CS 122 Disaster Risk Reduction & Management. Sports Kinetics Club adviser (AY 2023-2024)'],
        ['professor', self::GROUP_MATH, 'Eula Ceelin V. Barcarse', 'GEC 1 Understanding the Self'],
        ['professor', self::GROUP_MATH, 'Mary Ann D. Especial, MAEd', 'GEC 2 Mga Babasahin Hinggil sa Kasaysayan ng Pilipinas'],
        ['professor', self::GROUP_MATH, 'Montisso G. Navarro, MAEd', 'GEC 5 Purposive Communication. STAND adviser (AY 2023-2024)'],
        ['professor', self::GROUP_MATH, 'Kimberly Alamares', 'GEC 6 Art Appreciation. GEC Faculty Member'],
        ['professor', self::GROUP_MATH, 'Corazon G. Bongalosa', 'GEC Faculty and IRO Coordinator'],
        ['professor', self::GROUP_MATH, 'Charmaine J. Mesa', 'Path Fit 1 to 3 (Physical Activities Toward Health and Fitness)'],

        // Administration, Other Colleges, and Coordinators
        ['staff', self::GROUP_ADMIN, 'Ma. Elena C. Demdam, PhD', 'Campus Director'],
        ['staff', self::GROUP_ADMIN, 'Diana V. Sales, DBA', 'Former CBME Dean. BS Entrepreneurship Core Faculty Member'],
        ['staff', self::GROUP_ADMIN, 'Led L. Despuig, DBA', 'Program Chair, BS Entrepreneurship'],
        ['staff', self::GROUP_ADMIN, 'Abbie Dale A. Goyal, MAEd', 'Student Development & Services Coordinator. SSC adviser. Adviser of Best BPA Thesis 2025'],
        ['staff', self::GROUP_ADMIN, 'Jopet Vincent B. Medalla, MAEd', 'Coordinator, Student Development & Services. English lecturer, CICT'],
        ['staff', self::GROUP_ADMIN, 'Rytzz M. Obsum', 'Coordinator, Student Council Affairs. CBI adviser (AY 2023-2024)'],
        ['staff', self::GROUP_ADMIN, 'Rommel R. Regala', 'Adviser of 2nd Best BPA Thesis 2025'],
        ['staff', self::GROUP_ADMIN, 'Marilyn N. Inocentes, MBA', 'Coordinator, ILDO/Placement'],
        ['staff', self::GROUP_ADMIN, 'Charmaine G. Janoras, MAEd', 'Coordinator, Sports'],
        ['staff', self::GROUP_ADMIN, 'Renibec A. Balaguer, MMPA', 'Campus Registrar'],
        ['staff', self::GROUP_ADMIN, 'Atty. Michael B. Bongalonta, CPA, DBA', 'JPIA adviser (AY 2023-2024)'],
        ['staff', self::GROUP_ADMIN, 'Eddie Jr. P. Golpeo, LPT', 'UPS adviser (AY 2023-2024)'],
        ['staff', self::GROUP_ADMIN, 'Gloriane G. Delmonte, MBA', 'YES adviser (AY 2023-2024)'],
        ['staff', self::GROUP_ADMIN, 'Amelyn G. Gonzales, RN', 'Red Cross Youth Council adviser (AY 2023-2024)'],
        ['staff', self::GROUP_ADMIN, 'John Mathew D. Diño', 'The Freethinker adviser (AY 2023-2024)'],

        // Security guards. The source list names none, so these stay as
        // placeholders until the real guard names are supplied.
        ['guard', self::GROUP_SECURITY, 'Noel R. Fernandez', 'Security Guard'],
        ['guard', self::GROUP_SECURITY, 'Danilo S. Perez', 'Security Guard'],
        ['guard', self::GROUP_SECURITY, 'Arnel B. Torres', 'Security Guard'],
        ['guard', self::GROUP_SECURITY, 'Joel M. Aquino', 'Security Guard'],
    ];

    public function run(): void
    {
        Person::whereIn('name', self::LEGACY_SAMPLE_NAMES)->delete();

        foreach (self::ROSTER as [$category, $group, $name, $role]) {
            Person::updateOrCreate(
                ['category' => $category, 'name' => $name],
                [
                    'group_label' => $group,
                    'department_or_role' => $role,
                    'image_path' => self::PLACEHOLDER_IMAGE,
                ],
            );
        }
    }
}
