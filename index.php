<?php
session_start();

$success_message = '';
$error_message = '';
$form_data = [
    'full_name'        => '',
    'email'            => '',
    'phone'            => '',
    'dob'              => '',
    'gender'           => '',
    'department'       => '',
    'doctor'           => '',
    'appointment_date' => '',
    'preferred_time'   => '',
    'appointment_type' => 'in-person',
    'symptoms'         => '',
    'additional_notes' => ''
];

if (isset($_SESSION['error_message'])) {
    $error_message = $_SESSION['error_message'];
    $form_data = $_SESSION['form_data'] ?? $form_data;
    unset($_SESSION['error_message'], $_SESSION['form_data']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medicare Plus — Book Appointment</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

    <!-- ═══════════ HEADER ═══════════ -->
    <header class="header">
        <div class="header-inner">
            <div class="brand">
                <img src="logo.jpg" alt="Medicare Plus" class="brand-logo">
                <div class="brand-text">
                    <span class="brand-name">MEDICARE <span class="brand-highlight">PLUS</span></span>
                    <span class="brand-tagline">Quality Healthcare, Just One Appointment Away</span>
                </div>
            </div>
        </div>
    </header>

    <!-- ═══════════ NOTIFICATION ═══════════ -->
    <?php if ($error_message): ?>
    <div class="notification error" id="notification">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
        <span><?php echo htmlspecialchars($error_message); ?></span>
        <button class="notif-close" onclick="this.parentElement.remove()">&times;</button>
    </div>
    <?php endif; ?>

    <!-- ═══════════ TWO-COLUMN LAYOUT ═══════════ -->
    <main class="main-content">

        <!-- ──────── LEFT COLUMN: Form ──────── -->
        <div class="left-column">
            <form action="process.php" method="POST" id="appointmentForm" novalidate>

                <!-- SECTION 1 — Patient Information -->
                <div class="section">
                    <div class="section-heading">
                        <span class="section-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        </span>
                        <h2>Patient Information</h2>
                    </div>

                    <div class="field">
                        <label for="full_name">Full Name <span class="req">*</span></label>
                        <div class="input-wrap">
                            <span class="field-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span>
                            <input type="text" name="full_name" id="full_name" placeholder="Enter your full name"
                                   value="<?php echo htmlspecialchars($form_data['full_name']); ?>" required>
                        </div>
                    </div>

                    <div class="field">
                        <label for="email">Email Address <span class="req">*</span></label>
                        <div class="input-wrap">
                            <span class="field-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 4l-10 7L2 4"/></svg></span>
                            <input type="email" name="email" id="email" placeholder="Enter your email address"
                                   value="<?php echo htmlspecialchars($form_data['email']); ?>" required>
                        </div>
                    </div>

                    <div class="field">
                        <label for="phone">Phone Number <span class="req">*</span></label>
                        <div class="input-wrap">
                            <span class="field-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2A19.79 19.79 0 013.09 5.18 2 2 0 015.11 3h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 11.91a16 16 0 006 6l2.27-2.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg></span>
                            <input type="tel" name="phone" id="phone" placeholder="Enter your phone number"
                                   value="<?php echo htmlspecialchars($form_data['phone']); ?>" required>
                        </div>
                    </div>

                    <div class="field-row">
                        <div class="field">
                            <label for="dob">Date of Birth <span class="req">*</span></label>
                            <div class="input-wrap">
                                <span class="field-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></span>
                                <input type="date" name="dob" id="dob"
                                       value="<?php echo htmlspecialchars($form_data['dob']); ?>" required>
                            </div>
                        </div>
                        <div class="field">
                            <label for="gender">Gender <span class="req">*</span></label>
                            <div class="input-wrap select-wrap">
                                <span class="field-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="7" r="4"/><path d="M5.5 21a6.5 6.5 0 0113 0"/></svg></span>
                                <select name="gender" id="gender" required>
                                    <option value="" disabled <?php echo $form_data['gender'] === '' ? 'selected' : ''; ?>>Select Gender</option>
                                    <option value="Male"   <?php echo $form_data['gender'] === 'Male'   ? 'selected' : ''; ?>>Male</option>
                                    <option value="Female" <?php echo $form_data['gender'] === 'Female' ? 'selected' : ''; ?>>Female</option>
                                    <option value="Other"  <?php echo $form_data['gender'] === 'Other'  ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SECTION 2 — Appointment Details -->
                <div class="section">
                    <div class="section-heading">
                        <span class="section-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/><path d="M9 16l2 2 4-4"/></svg>
                        </span>
                        <h2>Appointment Details</h2>
                    </div>

                    <div class="field">
                        <label for="department">Select Department <span class="req">*</span></label>
                        <div class="input-wrap select-wrap">
                            <span class="field-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg></span>
                            <select name="department" id="department" required>
                                <option value="" disabled <?php echo $form_data['department'] === '' ? 'selected' : ''; ?>>Select Department</option>
                                <option value="General Medicine" <?php echo $form_data['department'] === 'General Medicine' ? 'selected' : ''; ?>>General Medicine</option>
                                <option value="Cardiology"       <?php echo $form_data['department'] === 'Cardiology'       ? 'selected' : ''; ?>>Cardiology</option>
                                <option value="Dermatology"      <?php echo $form_data['department'] === 'Dermatology'      ? 'selected' : ''; ?>>Dermatology</option>
                                <option value="Pediatrics"       <?php echo $form_data['department'] === 'Pediatrics'       ? 'selected' : ''; ?>>Pediatrics</option>
                                <option value="Dental Care"      <?php echo $form_data['department'] === 'Dental Care'      ? 'selected' : ''; ?>>Dental Care</option>
                                <option value="Orthopedics"      <?php echo $form_data['department'] === 'Orthopedics'      ? 'selected' : ''; ?>>Orthopedics</option>
                            </select>
                        </div>
                    </div>

                    <div class="field">
                        <label for="doctor">Select Doctor <span class="req">*</span></label>
                        <div class="input-wrap select-wrap">
                            <span class="field-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><path d="M12 18v-6"/><path d="M9 15h6"/></svg></span>
                            <select name="doctor" id="doctor" required>
                                <option value="" disabled <?php echo $form_data['doctor'] === '' ? 'selected' : ''; ?>>Select Doctor</option>
                                <option value="Dr. Ahmed Khan"     <?php echo $form_data['doctor'] === 'Dr. Ahmed Khan'     ? 'selected' : ''; ?>>Dr. Ahmed Khan</option>
                                <option value="Dr. Sara Ali"       <?php echo $form_data['doctor'] === 'Dr. Sara Ali'       ? 'selected' : ''; ?>>Dr. Sara Ali</option>
                                <option value="Dr. Usman Tariq"    <?php echo $form_data['doctor'] === 'Dr. Usman Tariq'    ? 'selected' : ''; ?>>Dr. Usman Tariq</option>
                                <option value="Dr. Ayesha Noor"    <?php echo $form_data['doctor'] === 'Dr. Ayesha Noor'    ? 'selected' : ''; ?>>Dr. Ayesha Noor</option>
                                <option value="Dr. Bilal Hussain"  <?php echo $form_data['doctor'] === 'Dr. Bilal Hussain'  ? 'selected' : ''; ?>>Dr. Bilal Hussain</option>
                                <option value="Dr. Fatima Zahra"   <?php echo $form_data['doctor'] === 'Dr. Fatima Zahra'   ? 'selected' : ''; ?>>Dr. Fatima Zahra</option>
                            </select>
                        </div>
                    </div>

                    <div class="field-row">
                        <div class="field">
                            <label for="appointment_date">Appointment Date <span class="req">*</span></label>
                            <div class="input-wrap">
                                <span class="field-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></span>
                                <input type="date" name="appointment_date" id="appointment_date"
                                       value="<?php echo htmlspecialchars($form_data['appointment_date']); ?>" required>
                            </div>
                        </div>
                        <div class="field">
                            <label for="preferred_time">Preferred Time <span class="req">*</span></label>
                            <div class="input-wrap select-wrap">
                                <span class="field-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></span>
                                <select name="preferred_time" id="preferred_time" required>
                                    <option value="" disabled <?php echo $form_data['preferred_time'] === '' ? 'selected' : ''; ?>>Select Time</option>
                                    <option value="09:00 AM" <?php echo $form_data['preferred_time'] === '09:00 AM' ? 'selected' : ''; ?>>09:00 AM</option>
                                    <option value="09:30 AM" <?php echo $form_data['preferred_time'] === '09:30 AM' ? 'selected' : ''; ?>>09:30 AM</option>
                                    <option value="10:00 AM" <?php echo $form_data['preferred_time'] === '10:00 AM' ? 'selected' : ''; ?>>10:00 AM</option>
                                    <option value="10:30 AM" <?php echo $form_data['preferred_time'] === '10:30 AM' ? 'selected' : ''; ?>>10:30 AM</option>
                                    <option value="11:00 AM" <?php echo $form_data['preferred_time'] === '11:00 AM' ? 'selected' : ''; ?>>11:00 AM</option>
                                    <option value="11:30 AM" <?php echo $form_data['preferred_time'] === '11:30 AM' ? 'selected' : ''; ?>>11:30 AM</option>
                                    <option value="12:00 PM" <?php echo $form_data['preferred_time'] === '12:00 PM' ? 'selected' : ''; ?>>12:00 PM</option>
                                    <option value="02:00 PM" <?php echo $form_data['preferred_time'] === '02:00 PM' ? 'selected' : ''; ?>>02:00 PM</option>
                                    <option value="02:30 PM" <?php echo $form_data['preferred_time'] === '02:30 PM' ? 'selected' : ''; ?>>02:30 PM</option>
                                    <option value="03:00 PM" <?php echo $form_data['preferred_time'] === '03:00 PM' ? 'selected' : ''; ?>>03:00 PM</option>
                                    <option value="03:30 PM" <?php echo $form_data['preferred_time'] === '03:30 PM' ? 'selected' : ''; ?>>03:30 PM</option>
                                    <option value="04:00 PM" <?php echo $form_data['preferred_time'] === '04:00 PM' ? 'selected' : ''; ?>>04:00 PM</option>
                                    <option value="04:30 PM" <?php echo $form_data['preferred_time'] === '04:30 PM' ? 'selected' : ''; ?>>04:30 PM</option>
                                    <option value="05:00 PM" <?php echo $form_data['preferred_time'] === '05:00 PM' ? 'selected' : ''; ?>>05:00 PM</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="field">
                        <label>Appointment Type <span class="req">*</span></label>
                        <div class="radio-group">
                            <label class="radio-card <?php echo $form_data['appointment_type'] === 'in-person' ? 'selected' : ''; ?>">
                                <input type="radio" name="appointment_type" value="in-person"
                                       <?php echo $form_data['appointment_type'] === 'in-person' ? 'checked' : ''; ?> required>
                                <span class="radio-icon">
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                                </span>
                                <span class="radio-label">In-Person Visit</span>
                            </label>
                            <label class="radio-card <?php echo $form_data['appointment_type'] === 'online' ? 'selected' : ''; ?>">
                                <input type="radio" name="appointment_type" value="online"
                                       <?php echo $form_data['appointment_type'] === 'online' ? 'checked' : ''; ?>>
                                <span class="radio-icon">
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                                </span>
                                <span class="radio-label">Online Consultation</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- SECTION 3 — Health Information -->
                <div class="section">
                    <div class="section-heading">
                        <span class="section-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                        </span>
                        <h2>Health Information</h2>
                    </div>

                    <div class="field">
                        <label for="symptoms">Reason for Visit / Symptoms <span class="req">*</span></label>
                        <div class="input-wrap textarea-wrap">
                            <textarea name="symptoms" id="symptoms" rows="4"
                                      placeholder="Describe your symptoms or reason for appointment..." required><?php echo htmlspecialchars($form_data['symptoms']); ?></textarea>
                        </div>
                    </div>

                    <div class="field">
                        <label for="additional_notes">Additional Notes</label>
                        <div class="input-wrap textarea-wrap">
                            <textarea name="additional_notes" id="additional_notes" rows="3"
                                      placeholder="Enter any additional information..."><?php echo htmlspecialchars($form_data['additional_notes']); ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Submit -->
                <button type="submit" class="submit-btn">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/><path d="M9 16l2 2 4-4"/></svg>
                    BOOK APPOINTMENT
                </button>

            </form>
        </div>

        <!-- ──────── RIGHT COLUMN: Sidebar ──────── -->
        <div class="right-column">
            <div class="sidebar-sticky">

                <!-- Appointment Summary (live preview) -->
                <div class="sidebar-card summary-card">
                    <h3 class="sidebar-title">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        Appointment Summary
                    </h3>
                    <div class="summary-row">
                        <span class="s-label">Department</span>
                        <span class="s-value" id="s-department">—</span>
                    </div>
                    <div class="summary-row">
                        <span class="s-label">Doctor</span>
                        <span class="s-value" id="s-doctor">—</span>
                    </div>
                    <div class="summary-row">
                        <span class="s-label">Date</span>
                        <span class="s-value" id="s-date">—</span>
                    </div>
                    <div class="summary-row">
                        <span class="s-label">Time</span>
                        <span class="s-value" id="s-time">—</span>
                    </div>
                    <div class="summary-row">
                        <span class="s-label">Type</span>
                        <span class="s-value" id="s-type">In-Person Visit</span>
                    </div>
                    <div class="summary-divider"></div>
                    <div class="summary-row total-row">
                        <span class="s-label">Consultation Fee</span>
                        <span class="s-total" id="s-fee">Rs 1,500.00</span>
                    </div>
                </div>

                <!-- Why Choose Us -->
                <div class="sidebar-card features-card">
                    <h3 class="sidebar-title">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        Why Choose Us
                    </h3>
                    <ul class="features-list">
                        <li>
                            <span class="feature-dot"></span>
                            Experienced & Certified Doctors
                        </li>
                        <li>
                            <span class="feature-dot"></span>
                            24/7 Emergency Support
                        </li>
                        <li>
                            <span class="feature-dot"></span>
                            Online & In-Person Consultations
                        </li>
                        <li>
                            <span class="feature-dot"></span>
                            Affordable Healthcare Plans
                        </li>
                        <li>
                            <span class="feature-dot"></span>
                            Modern Diagnostic Facilities
                        </li>
                    </ul>
                </div>

                <!-- Working Hours -->
                <div class="sidebar-card hours-card">
                    <h3 class="sidebar-title">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        Working Hours
                    </h3>
                    <div class="hours-row">
                        <span>Monday – Friday</span>
                        <span class="hours-time">9:00 AM – 5:00 PM</span>
                    </div>
                    <div class="hours-row">
                        <span>Saturday</span>
                        <span class="hours-time">9:00 AM – 2:00 PM</span>
                    </div>
                    <div class="hours-row">
                        <span>Sunday</span>
                        <span class="hours-time closed">Closed</span>
                    </div>
                </div>

                <!-- Contact -->
                <div class="sidebar-card contact-card">
                    <h3 class="sidebar-title">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2A19.79 19.79 0 013.09 5.18 2 2 0 015.11 3h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 11.91a16 16 0 006 6l2.27-2.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                        Need Help?
                    </h3>
                    <p class="contact-line">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2A19.79 19.79 0 013.09 5.18 2 2 0 015.11 3h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 11.91a16 16 0 006 6l2.27-2.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                        +92 300 1234567
                    </p>
                    <p class="contact-line">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 4l-10 7L2 4"/></svg>
                        info@medicareplus.com
                    </p>
                </div>

            </div>
        </div>

    </main>

    <script>
        // ── Auto-dismiss notification ──
        const notif = document.getElementById('notification');
        if (notif) {
            setTimeout(() => { notif.style.opacity = '0'; setTimeout(() => notif.remove(), 300); }, 5000);
        }

        // ── Radio-card visual toggle ──
        document.querySelectorAll('.radio-card input[type="radio"]').forEach(r => {
            r.addEventListener('change', () => {
                document.querySelectorAll('.radio-card').forEach(c => c.classList.remove('selected'));
                r.closest('.radio-card').classList.add('selected');
                // Update sidebar
                updateSummary();
            });
        });

        // ── Prevent past dates ──
        const today = new Date().toISOString().split('T')[0];
        const apptDate = document.getElementById('appointment_date');
        if (apptDate) apptDate.setAttribute('min', today);

        // ── Live sidebar summary updates ──
        const fields = ['department', 'doctor', 'appointment_date', 'preferred_time'];
        fields.forEach(id => {
            const el = document.getElementById(id);
            if (el) el.addEventListener('change', updateSummary);
        });

        function updateSummary() {
            const dept = document.getElementById('department');
            const doc  = document.getElementById('doctor');
            const date = document.getElementById('appointment_date');
            const time = document.getElementById('preferred_time');
            const type = document.querySelector('input[name="appointment_type"]:checked');

            document.getElementById('s-department').textContent = dept.value || '—';
            document.getElementById('s-doctor').textContent     = doc.value  || '—';

            if (date.value) {
                const d = new Date(date.value + 'T00:00:00');
                document.getElementById('s-date').textContent = d.toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric', year: 'numeric' });
            } else {
                document.getElementById('s-date').textContent = '—';
            }

            document.getElementById('s-time').textContent = time.value || '—';
            document.getElementById('s-type').textContent = type && type.value === 'online' ? 'Online Consultation' : 'In-Person Visit';

            // Dynamic fee
            const fee = type && type.value === 'online' ? 'Rs 800.00' : 'Rs 1,500.00';
            document.getElementById('s-fee').textContent = fee;
        }
    </script>

</body>
</html>
