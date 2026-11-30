<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
require_login();

$fullName = (string)($_SESSION['full_name'] ?? 'Learner');
$firstName = explode(' ', trim($fullName))[0] ?: 'Learner';
$course = (string)($_GET['course'] ?? '');
$module = (string)($_GET['module'] ?? '');
$isChildProtection = $course === '' || $course === 'child-protection';
$isGenderEquality = $course === 'gender-equality';
$title = $course === 'gender-equality'
    ? 'Gender Equality & Inclusion'
    : 'Child Protection & Safeguarding';
$showPolicy = $isChildProtection && $module === 'child-protection-policy';
$showGesiPolicy = $isGenderEquality && $module === 'gesi-policy';
$showModuleContent = $showPolicy || $showGesiPolicy;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($showPolicy ? 'Child Protection and Safeguarding Policy' : ($showGesiPolicy ? 'GESI Policy' : $title)) ?></title>
    <link rel="stylesheet" href="style.css?v=20261129-box-contrast">
</head>
<body class="dashboard-page feature-page">
<aside class="dashboard-sidebar">
    <a class="dashboard-brand" href="dashboard.php"><img class="dashboard-brand-mark" src="images/Plan_Logo.jpeg" alt="Plan International"><span>Plan International<small>Sierra Leone</small></span></a>
    <?php require __DIR__ . '/includes/dashboard-navigation.php'; ?>
    <div class="dashboard-user"><span class="dashboard-avatar"><?= e(strtoupper(substr($firstName, 0, 1))) ?></span><div><strong><?= e($fullName) ?></strong><small>Member</small></div><a href="logout.php">↪</a></div>
</aside>
<main class="feature-main">
    <header class="feature-header">
        <div><p class="dashboard-kicker"><?= $showModuleContent ? 'MODULE CONTENT' : 'TRAINING COURSE' ?></p><h1><?= e($showPolicy ? 'Child Protection and Safeguarding Policy' : ($showGesiPolicy ? 'Gender Equality and Social Inclusion Policy' : $title)) ?></h1></div>
        <a class="logout-button" href="<?= $showPolicy ? 'course.php?course=child-protection' : ($showGesiPolicy ? 'course.php?course=gender-equality' : 'learning.php') ?>"><?= $showModuleContent ? 'Back to Course' : 'Back to Learning' ?></a>
    </header>

    <?php if ($showPolicy): ?>
    <article class="feature-card safeguarding-policy">
        <header class="policy-heading">
            <p class="dashboard-kicker">CHILD PROTECTION AND SAFEGUARDING POLICY</p>
            <div class="policy-meta">
                <div><strong>Organization Name</strong><span>Plan International Sierra Leone</span></div>
                <div><strong>Effective Date</strong><span>January 2026</span></div>
                <div><strong>Review Date</strong><span>February 2026</span></div>
                <div><strong>Policy Owner / Designated Safeguarding Lead (DSL)</strong><span>Sahr Kobba</span></div>
            </div>
        </header>

        <section>
            <h2>1. Policy Statement and Commitment</h2>
            <p>Plan International Sierra Leone is fully committed to safeguarding and promoting the welfare, safety, and rights of all children and young people under the age of 18 who come into contact with our organization, programs, staff, or partners.</p>
            <p>We believe that every child has an equal right to protection from all forms of harm, abuse, neglect, and exploitation, regardless of age, gender, disability, ethnicity, religion, socioeconomic status, or background. Plan International Sierra Leone maintains a strict <strong>zero-tolerance stance</strong> toward child abuse and exploitation. The best interests of the child will always be the primary consideration in all actions and decisions taken by the organization.</p>
        </section>

        <section>
            <h2>2. Scope and Applicability</h2>
            <p>This policy is mandatory and applies to all individuals associated with Plan International Sierra Leone, including:</p>
            <ul>
                <li>Full-time, part-time, and temporary employees</li>
                <li>Board members, trustees, and senior leadership</li>
                <li>Volunteers, interns, and fellows</li>
                <li>Contractors, consultants, vendors, and service providers</li>
                <li>Partner organizations, donors, journalists, and visitors entering our premises or programs</li>
            </ul>
            <p>Failure to comply with this policy will result in disciplinary action, up to and including termination of employment, revocation of contracts, and referral to statutory law enforcement authorities.</p>
        </section>

        <section>
            <h2>3. Legal and Regulatory Framework</h2>
            <p>This policy aligns with international human rights standards, specifically the <strong>United Nations Convention on the Rights of the Child (UNCRC)</strong>, as well as national child protection laws, including the <strong>Sierra Leone Child Rights Act (2007)</strong>, the <strong>Sexual Offences Act (2012, as amended in 2019)</strong>, and applicable local statutory reporting guidelines. Where local laws and this policy differ, the higher standard of child protection will apply.</p>
        </section>

        <section>
            <h2>4. Key Definitions</h2>
            <dl class="policy-definitions">
                <dt>Child</dt><dd>Any person under the age of 18 years.</dd>
                <dt>Safeguarding</dt><dd>Proactive measures taken to promote the welfare of children, prevent impairment of their physical or mental health and development, and ensure they grow up in safe, supportive environments.</dd>
                <dt>Child Protection</dt><dd>Reactive processes and interventions undertaken to protect specific children who are suffering—or are likely to suffer—significant harm.</dd>
                <dt>Physical Abuse</dt><dd>Actual or likely physical injury to a child, including hitting, shaking, burning, corporal punishment, or failing to prevent physical harm.</dd>
                <dt>Emotional / Psychological Abuse</dt><dd>Persistent emotional ill-treatment that causes severe and adverse effects on a child's emotional development, such as humiliation, threats, intimidation, isolation, or exploitation.</dd>
                <dt>Sexual Abuse and Exploitation (SEA)</dt><dd>Involving a child in sexual activities that they do not fully comprehend, are unable to give informed consent to, or that violate societal laws. This includes physical contact, non-contact activities such as exposure to pornography or grooming, and exchanging money, gifts, or favors for sexual acts.</dd>
                <dt>Neglect</dt><dd>Persistent failure to meet a child's basic physical, emotional, educational, or medical needs, likely to result in serious impairment of health or development.</dd>
            </dl>
        </section>

        <section>
            <h2>5. Safer Recruitment and Human Resources</h2>
            <p>Plan International Sierra Leone ensures that unsuitable individuals are prevented from working with children through rigorous vetting procedures:</p>
            <ol>
                <li><strong>Job Descriptions:</strong> All roles include a clear statement regarding the organization's commitment to child safeguarding.</li>
                <li><strong>Interviews:</strong> All candidates are asked structured safeguarding questions during interviews to assess their attitudes and suitability to work with children.</li>
                <li><strong>Reference Checks:</strong> At least two written and verbal references—including from the candidate's most recent employer—must be verified prior to hiring.</li>
                <li><strong>Background Checks:</strong> Criminal record / police clearance checks and identity verification are mandatory before any individual begins working with or around children.</li>
                <li><strong>Probationary Period:</strong> All new hires undergo a probationary period during which safeguarding compliance is actively monitored.</li>
            </ol>
        </section>

        <section>
            <h2>6. Code of Conduct</h2>
            <p>All personnel and representatives must adhere to the following behavioral standards at all times, both during and outside working hours:</p>
            <h3>Personnel MUST:</h3>
            <ul>
                <li>Treat all children with respect, dignity, and fairness.</li>
                <li>Maintain clear, professional boundaries with children at all times.</li>
                <li>Ensure that interactions with children take place in open, visible spaces whenever possible (the "two-adult rule").</li>
                <li>Obtain written informed consent from a parent or legal guardian before taking, storing, or publishing any photographs, videos, or personal stories of a child.</li>
                <li>Report any safeguarding concerns, suspicions, or policy breaches immediately.</li>
            </ul>
            <h3>Personnel MUST NOT:</h3>
            <ul>
                <li>Hit, slap, push, or use any form of corporal or physically humiliating punishment on a child.</li>
                <li>Engage in any form of sexual activity, suggestive behavior, or inappropriate physical contact with anyone under the age of 18, regardless of the local age of consent.</li>
                <li>Use language or behavior toward a child that is abusive, sexually provocative, demeaning, or culturally insensitive.</li>
                <li>Spend excessive time alone with a child in private, closed spaces, or invite a child to their private residence without explicit organizational and parental authorization.</li>
                <li>Communicate privately with children via personal phone numbers, personal email, or private social media messaging apps.</li>
                <li>Hire children for domestic or hazardous labor.</li>
            </ul>
        </section>

        <section>
            <h2>7. Digital Safeguarding and Media Ethics</h2>
            <ul>
                <li><strong>Informed Consent:</strong> Identifiable images, videos, or case studies of children may only be captured and shared with signed consent from a parent/guardian and verbal assent from the child.</li>
                <li><strong>Dignity and Safety:</strong> Visual content must present children respectfully and never reveal sensitive personal information (such as home addresses, school names, or medical/abuse histories) that could put the child at risk.</li>
                <li><strong>Online Safety:</strong> Any digital programs or online communications with children must occur strictly through monitored, organization-approved platforms.</li>
            </ul>
        </section>

        <section>
            <h2>8. Reporting and Response Procedures</h2>
            <h3>8.1 Designated Safeguarding Lead (DSL)</h3>
            <p>The organization appoints <strong>Sahr Kobba</strong> as the Designated Safeguarding Lead (DSL) and <strong>a Deputy DSL</strong> to support this role. They are responsible for overseeing policy implementation, managing reports, and liaising with external authorities.</p>
            <h3>8.2 How to Respond to a Disclosure from a Child</h3>
            <p>If a child discloses abuse to you:</p>
            <ol>
                <li><strong>Stay Calm and Listen:</strong> Reassure the child that they did the right thing by speaking up and that they are not to blame.</li>
                <li><strong>Do Not Promise Secrecy:</strong> Explain gently that you must share the information with people whose job it is to keep them safe.</li>
                <li><strong>Do Not Interrogate:</strong> Ask only open, clarifying questions if necessary; never lead the child or conduct your own investigation.</li>
                <li><strong>Record Accurately:</strong> Write down the child's exact words, the date, time, location, and observations immediately after the conversation.</li>
            </ol>
            <h3>8.3 Escalation and Investigation</h3>
            <ul>
                <li><strong>Immediate Reporting:</strong> All suspicions, allegations, or disclosures must be reported to the DSL within <strong>24 hours</strong> (or immediately if the child is in acute danger).</li>
                <li><strong>Mandatory Referral:</strong> Where there is reasonable cause to believe a child has suffered or is at risk of significant harm or criminal offense, the DSL will refer the case to statutory child protection agencies (such as the <strong>Ministry of Gender and Children's Affairs</strong>, the <strong>Sierra Leone Police Family Support Unit (FSU)</strong>, or local social welfare services).</li>
                <li><strong>Suspension Pending Investigation:</strong> If an allegation involves a staff member or volunteer, that individual will be immediately suspended from duties involving children while an impartial investigation takes place.</li>
            </ul>
        </section>

        <section>
            <h2>9. Confidentiality and Whistleblower Protection</h2>
            <ul>
                <li><strong>Confidentiality:</strong> All safeguarding records are stored securely with restricted access and shared strictly on a "need-to-know" basis to protect the child and the integrity of the investigation.</li>
                <li><strong>Whistleblower Protection:</strong> Plan International Sierra Leone strictly prohibits retaliation against anyone who reports a safeguarding concern in good faith. Malicious or intentionally false allegations, however, will be addressed through disciplinary procedures.</li>
            </ul>
        </section>

        <section>
            <h2>10. Training, Monitoring, and Policy Review</h2>
            <ul>
                <li><strong>Induction and Refreshers:</strong> All staff and volunteers must read, sign, and complete mandatory safeguarding training within their first month of joining, followed by annual refresher training.</li>
                <li><strong>Annual Review:</strong> Senior leadership and the Board will review this policy annually—or immediately following any major safeguarding incident or legislative update—to ensure ongoing effectiveness.</li>
            </ul>
        </section>

        <section class="policy-acknowledgement">
            <h2>11. Acknowledgement and Sign-Off</h2>
            <p><em>I confirm that I have read, understood, and agree to abide by the Plan International Sierra Leone Child Protection and Safeguarding Policy and Code of Conduct. I understand that any breach of this policy may result in disciplinary action and/or legal referral.</em></p>
        </section>
    </article>
    <?php elseif ($showGesiPolicy): ?>
    <article class="feature-card safeguarding-policy gesi-policy">
        <header class="policy-heading">
            <p class="dashboard-kicker">GENDER EQUALITY AND SOCIAL INCLUSION (GESI) POLICY</p>
            <div class="policy-meta">
                <div><strong>Organization Name</strong><span>Plan International</span></div>
                <div><strong>Effective Date</strong><span>January 2026</span></div>
                <div><strong>Review Date</strong><span>February 2026</span></div>
                <div><strong>Policy Owner / GESI Focal Point</strong><span>Mary Bangura</span></div>
            </div>
        </header>

        <section>
            <h2>1. Policy Statement and Purpose</h2>
            <p>Plan International is committed to advancing gender equality, equity, and social inclusion across all internal operations, leadership structures, partnerships, and community programs.</p>
            <p>We recognize that structural inequalities, discriminatory norms, and systemic barriers prevent women, girls, persons with disabilities, and marginalized groups from realizing their full potential. Our goal is not merely to avoid discrimination, but to actively dismantle barriers, redistribute opportunities, and foster an inclusive environment where every individual is respected, safe, and empowered to thrive.</p>
        </section>

        <section>
            <h2>2. Scope and Applicability</h2>
            <p>This policy applies to all individuals and entities associated with Plan International, including:</p>
            <ul>
                <li>Full-time, part-time, and temporary staff</li>
                <li>Board of Directors, trustees, and senior management</li>
                <li>Volunteers, interns, and fellows</li>
                <li>Consultants, contractors, vendors, and implementing partners</li>
                <li>Program participants, visitors, and stakeholders interacting with the organization</li>
            </ul>
        </section>

        <section>
            <h2>3. Legal and Normative Alignment</h2>
            <p>This policy is grounded in international human rights frameworks and national legislation in Sierra Leone, including:</p>
            <ul>
                <li>The Gender Equality and Women's Empowerment (GEWE) Act (2022), mandating minimum 30% female representation in governance, employment, and leadership, alongside equal pay and maternity protections.</li>
                <li>The Persons with Disability Act (2011)</li>
                <li>The Sexual Offences Act (2012, as amended in 2019)</li>
                <li>The Convention on the Elimination of All Forms of Discrimination Against Women (CEDAW)</li>
                <li>The UN Convention on the Rights of Persons with Disabilities (UNCRPD)</li>
            </ul>
        </section>

        <section>
            <h2>4. Core Definitions</h2>
            <dl class="policy-definitions">
                <dt>Gender Equality</dt><dd>Equal rights, responsibilities, and opportunities for women, men, girls, and boys, ensuring that a person's rights and opportunities do not depend on their sex or gender.</dd>
                <dt>Gender Equity</dt><dd>Fairness of treatment according to respective needs. Equity recognizes that different groups start from different places and require targeted adjustments or resources to achieve equal outcomes.</dd>
                <dt>Social Inclusion</dt><dd>The deliberate process of improving the terms on which individuals and groups take part in society—specifically addressing barriers related to disability, age, rural/urban location, socioeconomic status, and ethnicity.</dd>
                <dt>Intersectionality</dt><dd>Understanding how overlapping identities (e.g., being a young woman with a disability in a rural community) compound disadvantage and require tailored solutions.</dd>
                <dt>Gender-Based Violence (GBV)</dt><dd>Any harmful act directed at an individual based on their gender, including sexual harassment, domestic violence, emotional abuse, and economic deprivation.</dd>
            </dl>
        </section>

        <section>
            <h2>5. Policy Commitments</h2>
            <h3>5.1 Governance and Leadership</h3>
            <ul>
                <li>Maintain at least 30% female representation (working toward 50/50 parity) across the Board of Directors, senior management, and decision-making committees in compliance with the GEWE Act (2022).</li>
                <li>Actively promote leadership pathways for women, youth, and persons with disabilities.</li>
            </ul>
            <h3>5.2 Workplace Culture and Human Resources</h3>
            <ul>
                <li><strong>Equal Pay for Equal Work:</strong> Ensure transparent, bias-free salary scales and benefits regardless of gender or disability status.</li>
                <li><strong>Family-Friendly Policies:</strong> Provide a minimum of 14 weeks of paid maternity leave (per national law), paternity leave, and flexible working arrangements or breastfeeding spaces for nursing parents.</li>
                <li><strong>Zero Tolerance for Harassment:</strong> Maintain strict zero tolerance for workplace sexual harassment, bullying, and discrimination, backed by confidential reporting channels.</li>
            </ul>
            <h3>5.3 Accessible and Inclusive Environments</h3>
            <ul>
                <li>Ensure offices, program venues, and washrooms are physically accessible (ramps, accessible toilets) for persons with physical disabilities.</li>
                <li>Provide reasonable accommodations—such as assistive technology, sign language interpretation, or large-print materials—for staff and program participants.</li>
            </ul>
        </section>

        <section>
            <h2>6. Practical Application Framework</h2>
            <p>To ensure this policy moves beyond paper into daily operations, Plan International enforces the following practical mechanisms across four core areas:</p>
            <h3>A. Recruitment and Hiring</h3>
            <ul>
                <li><strong>Blind Screening:</strong> Remove names, gender, age, and photos from CVs during initial shortlisting to eliminate unconscious bias.</li>
                <li><strong>Inclusive Job Adverts:</strong> Use gender-neutral language and explicitly include the statement: <em>"Women, youth, and persons with disabilities are strongly encouraged to apply."</em></li>
                <li><strong>Balanced Panels:</strong> Require every interview panel to include at least one woman and ensure standardized scoring rubrics are used for all candidates.</li>
            </ul>
            <h3>B. Program Design and Delivery (MEAL)</h3>
            <ul>
                <li><strong>Pre-Project Gender &amp; Disability Analysis:</strong> Conduct a rapid GESI assessment before launching any project to identify who might be excluded (for example, women unable to attend meetings due to care duties, or deaf youth lacking interpreters).</li>
                <li><strong>Accessible Scheduling &amp; Venues:</strong> Hold community meetings at times and locations safe and convenient for women and caregivers; provide childcare support or transport stipends where needed.</li>
                <li><strong>Disaggregated Data:</strong> Collect, analyze, and report all monitoring and evaluation (M&amp;E) data disaggregated by Sex, Age, and Disability (SADDD) using the Washington Group Short Set of Questions.</li>
            </ul>
            <h3>C. Budgeting and Procurement</h3>
            <ul>
                <li><strong>Gender-Responsive Budgeting:</strong> Dedicate a specific budget line (minimum 5%–10% of project budgets) for inclusion costs, such as disability accommodations, safe transport, or gender-specific outreach.</li>
                <li><strong>Inclusive Procurement:</strong> Give preference to women-owned and disability-owned businesses when selecting vendors and suppliers, provided quality and value-for-money standards are met.</li>
            </ul>
            <h3>D. Communications and Representation</h3>
            <ul>
                <li><strong>Dignified Storytelling:</strong> Portray women, girls, and persons with disabilities as active leaders, decision-makers, and experts—never as passive victims.</li>
                <li><strong>Balanced Voices:</strong> Ensure panel discussions, public events, and media quotes feature diverse representation rather than all-male panels.</li>
            </ul>
        </section>

        <section>
            <h2>7. Reporting, Accountability, and Grievance Mechanism</h2>
            <ul>
                <li><strong>GESI Focal Point:</strong> Mary Bangura is designated to oversee policy implementation, lead annual GESI audits, and advise teams on practical inclusion measures.</li>
                <li><strong>Safe Reporting:</strong> Any staff member, partner, or community member experiencing or witnessing discrimination, exclusion, or sexual harassment may report confidentially to the GESI Focal Point or HR Manager.</li>
                <li><strong>Non-Retaliation:</strong> Retaliation against anyone who raises a concern in good faith is a serious disciplinary offense and will result in immediate sanction.</li>
            </ul>
        </section>

        <section>
            <h2>8. Training and Annual Review</h2>
            <ul>
                <li><strong>Mandatory Onboarding:</strong> All staff, board members, and volunteers must complete GESI and Prevention of Sexual Exploitation, Abuse, and Harassment (PSEAH) training within 30 days of joining, with annual refreshers.</li>
                <li><strong>Annual GESI Audit:</strong> Senior management will review workforce demographics, pay equity, program accessibility, and incident logs annually to update targets and close gaps.</li>
            </ul>
        </section>
    </article>
    <?php else: ?>
    <section class="feature-card">
        <h2>Course Modules</h2>
        <article class="learning-detail"><div><h3>Module 1: Introduction</h3><p>Completed</p></div></article>
        <article class="learning-detail"><div><h3>Module 2: Core Principles</h3><p>Completed</p></div></article>
        <article class="learning-detail"><div><h3>Module 3: Practical Application</h3><p>Available now</p></div>
            <?php if ($isChildProtection): ?>
            <a class="feature-button" href="course.php?course=child-protection&amp;module=child-protection-policy">Start Module</a>
            <?php elseif ($isGenderEquality): ?>
            <a class="feature-button" href="course.php?course=gender-equality&amp;module=gesi-policy">Start Module</a>
            <?php else: ?>
            <a class="feature-button" href="#">Start Module</a>
            <?php endif; ?>
        </article>
    </section>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/includes/dashboard-footer.php'; ?>
</body>
</html>
