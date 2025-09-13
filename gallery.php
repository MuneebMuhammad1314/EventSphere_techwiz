<?php
include 'header.php';
require 'conn.php';
?>

<main>
    <section class="page-header">
        <div class="container">
            <h1>Gallery</h1>
            <p>Relive the memorable moments from our events</p>
        </div>
    </section>

    <section class="gallery-section">
        <div class="container">
            <div class="gallery-filter">
                <button class="filter-btn active" data-filter="all">All</button>
                <button class="filter-btn" data-filter="image">Images</button>
                <button class="filter-btn" data-filter="video">Videos</button>
            </div>

            <div class="gallery-grid">
                <?php
                $sql = "SELECT m.*, e.title AS event_title FROM media_gallery m 
                        JOIN events e ON m.event_id = e.event_id 
                        ORDER BY uploaded_on DESC";
                $result = $conn->query($sql);

                if ($result && $result->num_rows > 0) {
                    $count = 0;
                    while ($m = $result->fetch_assoc()) {
                        $count++;
                        $category = $m['file_type'];
                        $filePath = 'uploads/gallery/' . htmlspecialchars(basename($m['file_url']));
                        $caption = $m['caption'] ?? $m['event_title'] ?? 'Untitled Media';
                        $uploadedOn = $m['uploaded_on'] ?? date('Y-m-d');
                ?>
                        <div class="gallery-item" data-category="<?= $category ?>" style="<?= $count > 6 ? 'display:none;' : '' ?>">
                            <div class="gallery-thumb">
                                <?php if ($category === 'image'): ?>
                                    <img src="<?= $filePath ?>" alt="<?= htmlspecialchars($caption) ?>">
                                <?php else: ?>
                                    <video src="<?= $filePath ?>" muted></video>
                                <?php endif; ?>
                                <div class="gallery-overlay">
                                    <h3><?= htmlspecialchars($caption) ?></h3>
                                    <p><?= htmlspecialchars(substr($caption, 0, 30)) ?>...</p>
                                    <div class="gallery-actions">
                                        <a href="#" class="view-btn"
                                            data-type="<?= $category ?>"
                                            data-src="<?= $filePath ?>"
                                            data-title="<?= htmlspecialchars($caption) ?>"
                                            data-description="<?= htmlspecialchars($caption) ?>"
                                            data-category="<?= htmlspecialchars($category) ?>"
                                            data-date="<?= $uploadedOn ?>"><i class="fas fa-eye"></i></a>
                                        <a href="<?= $filePath ?>" class="download-btn" download><i class="fas fa-download"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                <?php
                    }
                } else {
                    echo "<p>No media available yet.</p>";
                }
                ?>
            </div>

            <div class="gallery-load-more text-center mt-4">
                <button class="btn btn-outline" id="load-more-btn">Load More</button>
                <div class="preloader" id="preloader" style="display: none;">
                    <div class="spinner"></div>
                </div>
            </div>
        </div>
    </section>
</main>

<div class="modal" id="mediaModal">
    <div class="modal-content">
        <span class="close-modal">&times;</span>
        <div class="modal-body">
            <div class="modal-media" id="modal-media"></div>
            <div class="modal-info">
                <h2 id="modal-title"></h2>
                <div class="modal-meta">
                    <span class="modal-category" id="modal-category"></span>
                    <span class="modal-date" id="modal-date"></span>
                </div>
                <p id="modal-description"></p>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

<style>
    .preloader {
        text-align: center;
        padding: 20px 0;
    }

    .spinner {
        width: 40px;
        height: 40px;
        margin: 0 auto;
        border: 4px solid #f3f3f3;
        border-top: 4px solid #6c63ff;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.8);
    }

    .modal-content {
        position: relative;
        background: #fff;
        margin: 5% auto;
        padding: 20px;
        width: 90%;
        max-width: 1000px;
        border-radius: 10px;
    }

    .close-modal {
        position: absolute;
        top: 15px;
        right: 25px;
        color: #aaa;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
    }

    .close-modal:hover {
        color: #000;
    }

    .modal-body {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
    }

    .modal-media {
        flex: 1;
        min-width: 300px;
    }

    .modal-media img,
    .modal-media video {
        width: 100%;
        border-radius: 8px;
    }

    .modal-info {
        flex: 1;
        min-width: 300px;
    }

    .modal-info h2 {
        margin-bottom: 15px;
        color: #333;
    }

    .modal-meta {
        display: flex;
        gap: 15px;
        margin-bottom: 20px;
    }

    .modal-category {
        background-color: rgba(108, 99, 255, 0.1);
        color: #6c63ff;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 500;
    }

    .modal-date {
        background-color: rgba(0, 0, 0, 0.1);
        color: #555;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 500;
    }

    .modal-info p {
        line-height: 1.6;
        color: #666;
    }

    @media(max-width:768px) {
        .modal-body {
            flex-direction: column;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('mediaModal');
        const modalMedia = document.getElementById('modal-media');
        const modalTitle = document.getElementById('modal-title');
        const modalCategory = document.getElementById('modal-category');
        const modalDate = document.getElementById('modal-date');
        const modalDescription = document.getElementById('modal-description');
        const closeModal = document.querySelector('.close-modal');

        document.querySelectorAll('.view-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const type = this.dataset.type;
                const src = this.dataset.src;
                const title = this.dataset.title;
                const category = this.dataset.category;
                const date = this.dataset.date;
                const description = this.dataset.description;
                modalMedia.innerHTML = '';
                if (type === 'image') {
                    modalMedia.innerHTML = `<img src="${src}" alt="${title}">`;
                } else {
                    modalMedia.innerHTML = `<video src="${src}" controls autoplay></video>`;
                }
                modalTitle.textContent = title;
                modalCategory.textContent = category;
                modalDate.textContent = date;
                modalDescription.textContent = description;
                modal.style.display = 'block';
                document.body.style.overflow = 'hidden';
            });
        });

        closeModal.addEventListener('click', function() {
            modal.style.display = 'none';
            modalMedia.innerHTML = '';
            document.body.style.overflow = 'auto';
        });
        window.addEventListener('click', function(e) {
            if (e.target === modal) {
                modal.style.display = 'none';
                modalMedia.innerHTML = '';
                document.body.style.overflow = 'auto';
            }
        });

        const filterBtns = document.querySelectorAll('.filter-btn');
        const galleryItems = document.querySelectorAll('.gallery-item');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                filterBtns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                const filter = this.dataset.filter;
                let visibleCount = 0;
                galleryItems.forEach(item => {
                    if (filter === 'all' || item.dataset.category === filter) {
                        visibleCount++;
                        if (visibleCount <= 6) {
                            item.style.display = 'block';
                        } else {
                            item.style.display = 'none';
                        }
                    } else {
                        item.style.display = 'none';
                    }
                });
                document.getElementById('load-more-btn').style.display = visibleCount > 6 ? 'inline-block' : 'none';
            });
        });

        const loadMoreBtn = document.getElementById('load-more-btn');
        const preloader = document.getElementById('preloader');

        loadMoreBtn.addEventListener('click', function() {
            preloader.style.display = 'block';
            loadMoreBtn.style.display = 'none';
            setTimeout(() => {
                document.querySelectorAll('.gallery-item').forEach(item => {
                    if (item.style.display === 'none' && (document.querySelector('.filter-btn.active').dataset.filter === 'all' || item.dataset.category === document.querySelector('.filter-btn.active').dataset.filter)) {
                        item.style.display = 'block';
                    }
                });
                preloader.style.display = 'none';
            }, 1500);
        });
    });
</script>