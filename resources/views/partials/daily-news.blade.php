<!-- ============================================
     DAILY NEWS PARTIAL VIEW
     resources/views/partials/daily_news.blade.php
     ============================================ -->

@php
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
@endphp

<section class="daily-news-section">
    <div class="container-fluid">
        <div class="daily-news-header">
            <h2 class="daily-news-title">Kunlik Yangiliklar</h2>
            <p class="daily-news-subtitle">
                ISFT Samarqand Filialining eng so'nggi yangiliklar, tadbirlari va e'lonlarini kuzatib boring
            </p>
        </div>

        <div class="news-grid">
            <!-- FEATURED NEWS -->
            @if($featured_news)
                <div class="featured-news">
                    @if($featured_news->image_path)
                        <img src="{{ Storage::url($featured_news->image_path) }}" 
                             alt="{{ $featured_news->title }}"
                             class="featured-image">
                    @else
                        <div class="news-image-placeholder">📰</div>
                    @endif
                    
                    <div class="featured-content">
                        <span class="featured-badge">⭐ Bosh E'lon</span>
                        <h3 class="featured-title">{{ $featured_news->title }}</h3>
                        <p class="featured-text">{{ $featured_news->description }}</p>
                        <a href="{{ route('news.show', $featured_news) }}" class="featured-button">
                            Batafsil O'qish
                        </a>
                    </div>
                </div>
            @endif

            <!-- NEWS CARDS -->
            @forelse($daily_news as $news)
                <div class="news-card">
                    <div style="position: relative;">
                        @if($news->image_path)
                            <img src="{{ Storage::url($news->image_path) }}" 
                                 alt="{{ $news->title }}"
                                 class="news-image"
                                 loading="lazy"
                                 decoding="async">
                        @else
                            <div class="news-image-placeholder">📰</div>
                        @endif
                        <span class="news-date-badge">{{ $news->published_at->format('d.m.Y') }}</span>
                    </div>
                    
                    <div class="news-content">
                        <span class="news-category">{{ $news->category }}</span>
                        <h3 class="news-title">{{ $news->title }}</h3>
                        <p class="news-text">{{ Str::limit($news->description, 100) }}</p>
                        
                        <div class="news-footer">
                            <span class="news-author">{{ $news->author ?? 'Admin' }}</span>
                            <a href="{{ route('news.show', $news) }}" class="news-read-more">
                                O'qish
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="news-empty">
                    <div class="news-empty-icon">📭</div>
                    <p class="news-empty-text">Yangiliklari hali yo'q</p>
                </div>
            @endforelse
        </div>

        <!-- View All Link -->
        <div class="text-center mt-5">
            <a href="{{ route('news.index') }}" class="btn btn-lg btn-outline-primary btn-view-all">
                <i class="bi bi-newspaper me-2"></i> Barcha Yangiliklar
            </a>
        </div>
    </div>
</section>

<style>
/* ============================================
   KUNLIK YANGILIKLAR STYLES
   ============================================ */

:root {
    --isft-red-primary: #b91c2e;
    --isft-red-dark: #8b0000;
    --isft-red-deep: #6b0000;
    --isft-gold: #ffd700;
    --isft-gold-light: #ffe55c;
    --isft-gold-dark: #d4af37;
    --isft-gold-glow: rgba(255, 215, 0, 0.4);
    --surface-light: #ffffff;
    --text-dark: #2c1810;
    --text-light: #ffffff;
    --shadow-red: 0 10px 40px rgba(185, 28, 46, 0.3);
    --shadow-red-lg: 0 20px 60px rgba(107, 0, 0, 0.5);
    --shadow-gold: 0 10px 40px rgba(255, 215, 0, 0.25);
    --shadow-gold-lg: 0 0 50px rgba(255, 215, 0, 0.6);
    --transition-base: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-20px); }
}

/* === DAILY NEWS SECTION === */
.daily-news-section {
    background: linear-gradient(135deg, #f5f0eb, #ffffff);
    padding: 6.5rem 1.5rem;
    position: relative;
    overflow: hidden;
}

.daily-news-section::before {
    content: "";
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at 50% 50%, rgba(185, 28, 46, 0.025), transparent 80%);
    z-index: 0;
}

.daily-news-header {
    text-align: center;
    margin-bottom: 5rem;
    position: relative;
    z-index: 1;
}

.daily-news-title {
    color: var(--isft-red-dark);
    font-weight: 900;
    text-transform: uppercase;
    letter-spacing: 4px;
    font-size: clamp(2.8rem, 6vw, 4.5rem);
    text-shadow: 0 2px 20px rgba(185, 28, 46, 0.2);
    margin-bottom: 1.5rem;
    position: relative;
}

.daily-news-title::after {
    content: "";
    position: absolute;
    bottom: -2rem;
    left: 50%;
    transform: translateX(-50%);
    width: 200px;
    height: 8px;
    background: linear-gradient(90deg, var(--isft-red-primary), var(--isft-gold));
    border-radius: 10px;
    box-shadow: 0 0 30px rgba(185, 28, 46, 0.4);
}

.daily-news-subtitle {
    color: var(--text-dark);
    font-weight: 600;
    max-width: 850px;
    margin: 0 auto;
    font-size: 1.25rem;
    line-height: 1.8;
    position: relative;
    z-index: 1;
}

/* === NEWS GRID === */
.news-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 2.5rem;
    position: relative;
    z-index: 1;
    max-width: 1400px;
    margin: 0 auto;
}

/* === NEWS CARD === */
.news-card {
    background: var(--surface-light);
    border-radius: 2.5rem;
    overflow: hidden;
    box-shadow: var(--shadow-red);
    transition: var(--transition-base);
    border: 5px solid var(--isft-gold);
    height: 100%;
    display: flex;
    flex-direction: column;
    position: relative;
    animation: slideIn 0.6s ease forwards;
}

.news-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, var(--isft-red-primary), var(--isft-gold), var(--isft-red-primary));
    z-index: 10;
}

.news-card:nth-child(1) { animation-delay: 0.1s; }
.news-card:nth-child(2) { animation-delay: 0.2s; }
.news-card:nth-child(3) { animation-delay: 0.3s; }
.news-card:nth-child(4) { animation-delay: 0.4s; }
.news-card:nth-child(5) { animation-delay: 0.5s; }
.news-card:nth-child(6) { animation-delay: 0.6s; }

.news-card:hover {
    transform: translateY(-12px);
    box-shadow: var(--shadow-red-lg), var(--shadow-gold);
}

/* === NEWS IMAGE === */
.news-image {
    width: 100%;
    height: 220px;
    object-fit: cover;
    transition: var(--transition-base);
    position: relative;
    background: linear-gradient(135deg, #e0e0e0, #f0f0f0);
}

.news-card:hover .news-image {
    transform: scale(1.08);
}

.news-image-placeholder {
    width: 100%;
    height: 220px;
    background: linear-gradient(135deg, var(--isft-red-deep), var(--isft-red-dark));
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--isft-gold);
    font-size: 4rem;
}

/* === NEWS DATE BADGE === */
.news-date-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    background: linear-gradient(135deg, var(--isft-gold), var(--isft-gold-light));
    color: var(--isft-red-dark);
    padding: 0.8rem 1.3rem;
    border-radius: 1.5rem;
    font-weight: 900;
    font-size: 0.95rem;
    box-shadow: 0 5px 25px rgba(255, 215, 0, 0.4);
    z-index: 5;
}

/* === NEWS CONTENT === */
.news-content {
    padding: 2.5rem;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

.news-category {
    display: inline-block;
    background: rgba(185, 28, 46, 0.1);
    color: var(--isft-red-primary);
    padding: 0.6rem 1.2rem;
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 1.2rem;
    width: fit-content;
}

.news-title {
    color: var(--isft-red-dark);
    font-weight: 900;
    font-size: 1.4rem;
    line-height: 1.4;
    margin-bottom: 1rem;
    transition: var(--transition-base);
}

.news-card:hover .news-title {
    color: var(--isft-red-primary);
}

.news-text {
    color: var(--text-dark);
    font-size: 1rem;
    line-height: 1.8;
    margin-bottom: 1.8rem;
    flex-grow: 1;
}

.news-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 1.5rem;
    border-top: 2px solid rgba(185, 28, 46, 0.1);
}

.news-author {
    font-size: 0.9rem;
    color: #999;
    font-weight: 600;
}

.news-read-more {
    display: inline-block;
    color: var(--text-light);
    font-weight: 900;
    border: 3px solid var(--isft-red-primary);
    border-radius: 50px;
    padding: 0.8rem 2rem;
    transition: var(--transition-base);
    background: linear-gradient(135deg, var(--isft-red-primary), var(--isft-red-dark));
    cursor: pointer;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    font-size: 0.85rem;
    box-shadow: var(--shadow-red);
    text-decoration: none;
}

.news-read-more:hover {
    background: var(--isft-gold);
    color: var(--isft-red-dark);
    border-color: var(--isft-gold);
    box-shadow: 0 0 0 0.4rem rgba(255, 215, 0, 0.2), var(--shadow-gold);
    transform: translateY(-2px);
}

/* === FEATURED NEWS === */
.featured-news {
    grid-column: 1 / -1;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 3rem;
    background: linear-gradient(135deg, var(--isft-red-deep), var(--isft-red-dark));
    color: var(--text-light);
    padding: 4rem;
    border-radius: 2.5rem;
    border: 5px solid var(--isft-gold);
    box-shadow: var(--shadow-red-lg), var(--shadow-gold);
    position: relative;
    overflow: hidden;
}

.featured-news::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -30%;
    width: 60%;
    height: 200%;
    background: radial-gradient(circle, rgba(255, 215, 0, 0.15), transparent 70%);
    animation: float 15s ease-in-out infinite;
}

.featured-image {
    width: 100%;
    height: 350px;
    border-radius: 2rem;
    object-fit: cover;
    border: 5px solid var(--isft-gold);
    box-shadow: 0 15px 50px rgba(0, 0, 0, 0.6);
    position: relative;
    z-index: 2;
}

.featured-content {
    display: flex;
    flex-direction: column;
    justify-content: center;
    position: relative;
    z-index: 2;
}

.featured-badge {
    display: inline-block;
    background: var(--isft-gold);
    color: var(--isft-red-dark);
    padding: 0.8rem 1.5rem;
    border-radius: 50px;
    font-weight: 900;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    margin-bottom: 1.5rem;
    width: fit-content;
}

.featured-title {
    color: var(--isft-gold);
    font-weight: 900;
    font-size: clamp(1.8rem, 4vw, 2.8rem);
    line-height: 1.3;
    margin-bottom: 1.5rem;
    text-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
}

.featured-text {
    color: var(--isft-gold-light);
    font-size: 1.1rem;
    line-height: 1.9;
    margin-bottom: 2.5rem;
}

.featured-button {
    align-self: flex-start;
    background: var(--isft-gold);
    color: var(--isft-red-dark);
    font-weight: 900;
    padding: 1.2rem 3rem;
    border: 3px solid var(--isft-gold);
    border-radius: 50px;
    cursor: pointer;
    text-transform: uppercase;
    letter-spacing: 2px;
    font-size: 1rem;
    transition: var(--transition-base);
    box-shadow: 0 10px 40px rgba(255, 215, 0, 0.3);
    text-decoration: none;
    display: inline-block;
}

.featured-button:hover {
    background: transparent;
    color: var(--isft-gold);
    box-shadow: 0 0 0 0.5rem rgba(255, 215, 0, 0.2), var(--shadow-gold);
    transform: translateY(-3px);
}

/* === EMPTY STATE === */
.news-empty {
    text-align: center;
    padding: 4rem 2rem;
    color: var(--text-dark);
}

.news-empty-icon {
    font-size: 4rem;
    color: var(--isft-gold);
    margin-bottom: 1rem;
}

.news-empty-text {
    font-size: 1.2rem;
    font-weight: 600;
}

/* === VIEW ALL BUTTON === */
.btn-view-all {
    color: var(--isft-red-primary);
    border-color: var(--isft-red-primary);
    font-weight: 900;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    padding: 1rem 2.5rem;
    transition: var(--transition-base);
}

.btn-view-all:hover {
    background: var(--isft-red-primary);
    color: white;
    transform: translateY(-3px);
}

/* === RESPONSIVE === */
@media (max-width: 1199px) {
    .featured-news {
        grid-template-columns: 1fr;
        gap: 2rem;
        padding: 3.5rem;
    }

    .featured-image {
        height: 280px;
    }
}

@media (max-width: 767px) {
    .daily-news-section {
        padding: 4.5rem 1.2rem;
    }

    .daily-news-title {
        font-size: 2.2rem;
        margin-bottom: 3rem;
    }

    .daily-news-title::after {
        width: 150px;
        height: 6px;
        bottom: -1.8rem;
    }

    .news-grid {
        gap: 2rem;
    }

    .featured-news {
        padding: 2.5rem 1.8rem;
        border: 4px solid var(--isft-gold);
    }

    .featured-title {
        font-size: 1.8rem;
    }

    .featured-button {
        padding: 1rem 2.5rem;
        font-size: 0.95rem;
    }

    .news-content {
        padding: 2rem;
    }

    .news-title {
        font-size: 1.25rem;
    }
}

@media (max-width: 575px) {
    .daily-news-section {
        padding: 3rem 1rem;
    }

    .news-grid {
        grid-template-columns: 1fr;
        gap: 1.8rem;
    }

    .featured-news {
        border-radius: 2rem;
        padding: 2rem 1.5rem;
        border: 3px solid var(--isft-gold);
    }

    .featured-image {
        height: 220px;
        border: 3px solid var(--isft-gold);
        border-radius: 1.5rem;
    }

    .featured-title {
        font-size: 1.5rem;
    }

    .news-card {
        border: 3px solid var(--isft-gold);
        border-radius: 2rem;
    }

    .news-image {
        height: 180px;
    }

    .news-content {
        padding: 1.8rem;
    }

    .news-title {
        font-size: 1.1rem;
    }

    .news-text {
        font-size: 0.95rem;
    }

    .btn-view-all {
        padding: 0.9rem 2rem;
        font-size: 0.95rem;
    }
}
</style>