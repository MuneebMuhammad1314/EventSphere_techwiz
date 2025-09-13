<?php include 'header.php'; ?>

<main>
    <?php


    $uid = $_SESSION['user_id'];

    $user_name = "User";
    $user_avatar = "studentavatar.png";
    $last_login = "Not available";

    
    $stmt = $conn->prepare("SELECT full_name, profile_pic  FROM user_details WHERE user_id=?");
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    $stmt->bind_result($db_name, $db_avatar);

    if ($stmt->fetch()) {
        if (!empty($db_name)) $user_name = $db_name;
        if (!empty($db_avatar)) $user_avatar = "uploads/" . $db_avatar;
        if (!empty($db_last_login)) $last_login = date("F j, Y, g:i A", strtotime($db_last_login));
    }
    $stmt->close();
    ?>


    <section class="dashboard-header" style="background:#f8f9fa; padding:30px 0; border-bottom:1px solid #ddd;">
        <div class="container">
            <div class="dashboard-welcome d-flex align-items-center">
                <div class="user-info d-flex align-items-center">
                    <div class="user-avatar me-3">
                        <img src="<?= htmlspecialchars($user_avatar) ?>"
                            alt="User Avatar"
                            style="width:80px; height:80px; border-radius:50%; object-fit:cover; border:3px solid #0d6efd;">
                    </div>
                    <div class="user-details">
                        <h1 style="font-size:1.8rem; margin:0;">Welcome back, <?= htmlspecialchars($user_name) ?>!</h1>

                    </div>
                </div>
            </div>
        </div>
    </section>





    <style>
        
        .settings-panel {
            position: fixed;
            top: 0;
            right: -400px;
            width: 400px;
            height: 100vh;
            background: var(--card-bg);
            box-shadow: -5px 0 15px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            transition: right 0.4s ease;
            overflow-y: auto;
        }

        .settings-panel.active {
            right: 0;
        }

        .settings-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            border-bottom: 1px solid #eee;
            background: var(--primary-color);
            color: white;
        }

        .settings-header h2 {
            margin: 0;
            font-size: 1.5rem;
        }

        .close-settings {
            background: none;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
            padding: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .settings-content {
            padding: 20px;
        }

        .settings-section {
            margin-bottom: 30px;
        }

        .settings-section h3 {
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
            color: var(--primary-color);
        }

        
        .theme-options {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .theme-option {
            text-align: center;
            cursor: pointer;
            padding: 10px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .theme-option:hover {
            background: #f5f5f5;
        }

        .theme-option.active {
            background: rgba(108, 99, 255, 0.1);
            border: 1px solid var(--primary-color);
        }

        .theme-preview {
            width: 100%;
            height: 80px;
            border-radius: 5px;
            overflow: hidden;
            margin-bottom: 8px;
            position: relative;
        }

        .light-theme {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
        }

        .light-theme .theme-header {
            height: 20px;
            background: #6c63ff;
        }

        .light-theme .theme-content {
            height: 60px;
            background: white;
        }

        .dark-theme {
            background: #2a2a2a;
            border: 1px solid #444;
        }

        .dark-theme .theme-header {
            height: 20px;
            background: #444;
        }

        .dark-theme .theme-content {
            height: 60px;
            background: #333;
        }

        .sunset-theme {
            background: #FFF8F0;
            border: 1px solid #FFD6A8;
        }

        .sunset-theme .theme-header {
            height: 20px;
            background: linear-gradient(to right, #FF7E5F, #FEB47B);
        }

        .sunset-theme .theme-content {
            height: 60px;
            background: #FFF8F0;
            position: relative;
        }

        .sunset-theme .theme-content::after {
            content: "";
            position: absolute;
            top: 50%;
            left: 10%;
            width: 80%;
            height: 2px;
            background: linear-gradient(to right, transparent, #FF7E5F, transparent);
        }

        
        .profile-editor {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .avatar-upload {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .avatar-preview {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            overflow: hidden;
            border: 3px solid var(--primary-color);
        }

        .avatar-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .profile-form .form-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .profile-form label {
            font-weight: 500;
            color: #555;
        }

        .profile-form input,
        .profile-form textarea,
        .profile-form select {
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: inherit;
            font-size: 1rem;
        }

        .profile-form input:focus,
        .profile-form textarea:focus,
        .profile-form select:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 2px rgba(108, 99, 255, 0.2);
        }

        
        @media (max-width: 768px) {
            .settings-panel {
                width: 100%;
                right: -100%;
            }

            .theme-options {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .settings-header {
                padding: 15px;
            }

            .settings-content {
                padding: 15px;
            }

            .profile-editor {
                gap: 15px;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            
            const settingsToggle = document.getElementById('settings-toggle');
            const settingsPanel = document.getElementById('settings-panel');
            const closeSettings = document.getElementById('close-settings');

            settingsToggle.addEventListener('click', function() {
                settingsPanel.classList.add('active');
                document.body.style.overflow = 'hidden';
            });

            closeSettings.addEventListener('click', function() {
                settingsPanel.classList.remove('active');
                document.body.style.overflow = 'auto';
            });

            
            const themeOptions = document.querySelectorAll('.theme-option');

            themeOptions.forEach(option => {
                option.addEventListener('click', function() {
                    const theme = this.getAttribute('data-theme');

                    
                    themeOptions.forEach(opt => opt.classList.remove('active'));

                    
                    this.classList.add('active');

                    
                    applyTheme(theme);

                    
                    localStorage.setItem('selectedTheme', theme);
                });
            });

            
            const savedTheme = localStorage.getItem('selectedTheme');
            if (savedTheme) {
                applyTheme(savedTheme);

                
                document.querySelector(`.theme-option[data-theme="${savedTheme}"]`).classList.add('active');
            }


            const avatarUpload = document.getElementById('avatar-upload');
            const avatarPreview = document.getElementById('avatar-preview');

            avatarUpload.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        avatarPreview.src = e.target.result;

                        
                        localStorage.setItem('avatarImage', e.target.result);
                    }
                    reader.readAsDataURL(file);
                }
            });

            
            const savedAvatar = localStorage.getItem('avatarImage');
            if (savedAvatar) {
                avatarPreview.src = savedAvatar;
            }

            
            const profileForm = document.querySelector('.profile-form');

            profileForm.addEventListener('submit', function(e) {
                e.preventDefault();

                
                const name = document.getElementById('profile-name').value;
                const email = document.getElementById('profile-email').value;
                const bio = document.getElementById('profile-bio').value;
                const department = document.getElementById('profile-department').value;

                
                const profileData = {
                    name: name,
                    email: email,
                    bio: bio,
                    department: department
                };

                localStorage.setItem('profileData', JSON.stringify(profileData));

                
                document.querySelector('.user-details h1').textContent = `Welcome back, ${name}!`;

                
                alert('Profile updated successfully!');
            });

            
            const savedProfile = localStorage.getItem('profileData');
            if (savedProfile) {
                const profileData = JSON.parse(savedProfile);

                document.getElementById('profile-name').value = profileData.name;
                document.getElementById('profile-email').value = profileData.email;
                document.getElementById('profile-bio').value = profileData.bio;
                document.getElementById('profile-department').value = profileData.department;

                
                document.querySelector('.user-details h1').textContent = `Welcome back, ${profileData.name}!`;
            }
        });

        
        function applyTheme(theme) {
            document.body.classList.remove('light-theme', 'dark-theme', 'sunset-theme');
            document.body.classList.add(theme + '-theme');

            
            if (theme === 'light') {
                document.documentElement.style.setProperty('--primary-color', '#6c63ff');
                document.documentElement.style.setProperty('--secondary-color', '#f5f5f5');
                document.documentElement.style.setProperty('--text-color', '#333');
                document.documentElement.style.setProperty('--light-text', '#777');
                document.documentElement.style.setProperty('--background', '#fff');
                document.documentElement.style.setProperty('--card-bg', '#fff');
            } else if (theme === 'dark') {
                document.documentElement.style.setProperty('--primary-color', '#8c84ff');
                document.documentElement.style.setProperty('--secondary-color', '#2a2a2a');
                document.documentElement.style.setProperty('--text-color', '#f0f0f0');
                document.documentElement.style.setProperty('--light-text', '#aaa');
                document.documentElement.style.setProperty('--background', '#1a1a1a');
                document.documentElement.style.setProperty('--card-bg', '#2a2a2a');
            } else if (theme === 'sunset') {
                document.documentElement.style.setProperty('--primary-color', '#FF7E5F');
                document.documentElement.style.setProperty('--secondary-color', '#FFF8F0');
                document.documentElement.style.setProperty('--text-color', '#5a3825');
                document.documentElement.style.setProperty('--light-text', '#8a6552');
                document.documentElement.style.setProperty('--background', '#FFF8F0');
                document.documentElement.style.setProperty('--card-bg', '#ffffff');
            }
        }
    </script>
    </div>
    </div>
    </section>

    <section class="dashboard-section">
        <div class="container">
            <div class="dashboard-grid">

               <div class="dashboard-card registrations">
    <div class="card-header">
        <h2>My Registrations</h2>
        <a href="my_pass.php" class="view-all">View All</a>
    </div>
    <div class="registrations-list">
        <?php
        
        $uid = $_SESSION['user_id'];

        
        $sql = "SELECT r.registration_id, r.status, e.title, e.date 
                FROM registrations r
                JOIN events e ON r.event_id = e.event_id
                WHERE r.student_id = ?
                ORDER BY e.date ASC
                LIMIT 5";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $uid);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                
                $day   = date("d", strtotime($row['date']));
                $month = date("M", strtotime($row['date']));

                
                $statusClass = strtolower($row['status']); 
                ?>
                <div class="registration-item">
                    <div class="event-date">
                        <span class="day"><?= $day ?></span>
                        <span class="month"><?= $month ?></span>
                    </div>
                    <div class="event-info">
                        <h3><?= htmlspecialchars($row['title']) ?></h3>
                        <p>Status: 
                            <span class="status <?= $statusClass ?>">
                                <?= ucfirst($row['status']) ?>
                            </span>
                        </p>
                    </div>
                    <div class="event-actions">
                        <a href="my_pass.php" 
                           class="btn btn-outline view-details">View Details</a>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<p style='padding:15px; color:#666;'>No registrations found.</p>";
        }
        $stmt->close();
        ?>
    </div>
</div>


                <?php
                
                include 'conn.php';


                $user_id = $_SESSION['user_id'] ?? 0;

                
                $cert_sql = "SELECT * FROM certificates WHERE student_id = ? ORDER BY issued_on DESC LIMIT 5";
                $stmt = $conn->prepare($cert_sql);
                $stmt->bind_param("i", $user_id);
                $stmt->execute();
                $cert_result = $stmt->get_result();

                
                $fb_sql = "SELECT * FROM feedback WHERE student_id = ? ORDER BY submitted_on DESC LIMIT 5";
                $stmt2 = $conn->prepare($fb_sql);
                $stmt2->bind_param("i", $user_id);
                $stmt2->execute();
                $fb_result = $stmt2->get_result();
                ?>

                
                <div class="dashboard-card certificates">
                    <div class="card-header">
                        <h2>My Certificates</h2>
                        <a href="all_certificates.php" class="view-all">View All</a>
                    </div>
                    <div class="certificates-list">
                        <?php if ($cert_result->num_rows > 0): ?>
                            <?php while ($c = $cert_result->fetch_assoc()): ?>
                                <div class="certificate-item">
                                    <div class="certificate-icon">
                                        <i class="fas fa-file-certificate"></i>
                                    </div>
                                    <div class="certificate-info">

                                        <p>Issued on: <?= date("F d, Y", strtotime($c['issued_on'])) ?></p>
                                    </div>
                                    <div class="certificate-actions">
                                        <a href="view_certificate.php">
                                            <i class="fas fa-download"></i> Download
                                        </a>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p>No certificates yet.</p>
                        <?php endif; ?>
                    </div>
                </div>

                
                <div class="dashboard-card feedback">
                    <div class="card-header">
                        <h2>Feedback History</h2>
                        <a href="all_feedback.php" class="view-all">View All</a>
                    </div>
                    <div class="feedback-list">
                        <?php if ($fb_result->num_rows > 0): ?>
                            <?php while ($f = $fb_result->fetch_assoc()): ?>
                                <div class="feedback-item">
                                    <div class="event-info">
                                        <h3><?= htmlspecialchars($f['comments']) ?></h3>
                                        <p>Submitted on: <?= date("F d, Y", strtotime($f['submitted_on'])) ?></p>
                                    </div>
                                    <div class="rating">
                                        <div class="stars">
                                            <?php
                                            $fullStars = floor($f['rating']);
                                            $halfStar = ($f['rating'] - $fullStars) >= 0.5;
                                            for ($i = 1; $i <= 5; $i++):
                                                if ($i <= $fullStars) echo '<i class="fas fa-star"></i>';
                                                elseif ($halfStar && $i == $fullStars + 1) echo '<i class="fas fa-star-half-alt"></i>';
                                                else echo '<i class="far fa-star"></i>';
                                            endfor;
                                            ?>
                                        </div>
                                        <span><?= $f['rating'] ?>/5</span>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p>No feedback submitted yet.</p>
                        <?php endif; ?>
                    </div>
                </div>



            </div>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>