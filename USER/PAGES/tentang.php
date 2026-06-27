<?php include('../INCLUDES/header.php'); ?>

<style>
body {
    padding-top: 80px;
    font-family: 'Roboto', sans-serif;
    background-color: #F5F5F5;
}

.card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: all 0.3s;
    overflow: hidden;
    margin-bottom: 2rem;
}

.card-header {
    background: var(--primary);
    color: var(--gold);
    border-radius: 15px 15px 0 0 !important;
    padding: 20px;
    border-bottom: 2px solid var(--gold);
}

.card-body {
    padding: 2rem;
}

/* Team Member Styles */
.team-member {
    text-align: center;
    margin-bottom: 30px;
    padding: 20px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.team-member img {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    object-fit: cover;
    margin-bottom: 15px;
    border: 3px solid var(--gold);
}

.team-member h5 {
    color: var(--gold);
    margin-bottom: 5px;
    font-size: 1.2rem;
}

.team-member p {
    color: #666;
    margin-bottom: 0;
}

/* Timeline Styles */
.timeline {
    position: relative;
    padding: 1rem 0;
}

.timeline-item {
    position: relative;
    padding: 1.5rem;
    background: white;
    border-radius: 15px;
    margin-bottom: 1.5rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.timeline-content h4 {
    color: var(--gold);
    margin-bottom: 0.5rem;
    font-size: 1.25rem;
}

.timeline-content p {
    color: #666;
    margin-bottom: 0;
}

/* Award Styles */
.award-item {
    text-align: center;
    padding: 2rem;
    background: white;
    border-radius: 15px;
    transition: all 0.3s;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    height: 100%;
}

.award-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

.award-item i {
    color: var(--gold);
    margin-bottom: 1rem;
    font-size: 2.5rem;
}

.award-item h5 {
    color: var(--gold);
    margin-bottom: 0.5rem;
    font-size: 1.2rem;
}

.award-item p {
    color: #666;
    margin-bottom: 0;
}

/* Stat Item Styles */
.stat-item {
    text-align: center;
    padding: 1.5rem;
    background: white;
    border-radius: 15px;
    margin-bottom: 1rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.stat-item i {
    color: var(--gold);
    margin-bottom: 1rem;
    font-size: 2rem;
}

.stat-item h4 {
    color: var(--gold);
    font-weight: bold;
    margin-bottom: 0.5rem;
    font-size: 1.5rem;
}

.stat-item p {
    color: #666;
    margin-bottom: 0;
}

/* Responsive Styles */
@media (max-width: 768px) {
    .card-body {
        padding: 1.5rem;
    }
    
    .team-member img {
        width: 120px;
        height: 120px;
    }
    
    .award-item {
        padding: 1.5rem;
    }
    
    .timeline-item {
        padding: 1rem;
    }
}
</style>

<div class="container my-5">
    <!-- Hotel Introduction -->
    <div class="card">
        <div class="card-header">
            <h4 class="mb-0"><i class="fas fa-utensils me-2"></i>Tentang Kami</h4>
        </div>
        <div class="row g-0">
            <div class="col-lg-6">
                <img src="https://storage.googleapis.com/a1aa/image/MqlbsaBCNR6sLZVw7dFPCUKWtqgwl3UniR8b3BJk2JYORteJA.jpg" 
                     class="w-100 h-100 object-fit-cover" 
                     alt="Restaurant Exterior">
            </div>
            <div class="col-lg-6">
                <div class="card-body p-5">
                    <h3 class="mb-4">Selamat Datang di Restaurant Dapur Rasa</h3>
                    <p class="text-muted mb-4">
                        Didirikan pada tahun 2010, Restaurant Dapur Rasa telah menjadi simbol kemewahan 
                        kuliner dan keramahan di jantung kota. Dengan lokasi strategis dan hidangan premium, 
                        kami berkomitmen memberikan pengalaman bersantap tak terlupakan bagi setiap pelanggan.
                    </p>
                    <div class="row g-4 mt-2">
                        <div class="col-6">
                            <div class="stat-item">
                                <i class="fas fa-chair fa-2x mb-2"></i>
                                <h4 class="mb-1">50+</h4>
                                <p class="text-muted mb-0">Meja Eksklusif</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-item">
                                <i class="fas fa-users fa-2x mb-2"></i>
                                <h4 class="mb-1">200+</h4>
                                <p class="text-muted mb-0">Staff Profesional</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-item">
                                <i class="fas fa-smile fa-2x mb-2"></i>
                                <h4 class="mb-1">10K+</h4>
                                <p class="text-muted mb-0">Pelanggan Puas</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-item">
                                <i class="fas fa-award fa-2x mb-2"></i>
                                <h4 class="mb-1">15+</h4>
                                <p class="text-muted mb-0">Penghargaan</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Executive Team -->
    <div class="card">
        <div class="card-header">
            <h4 class="mb-0"><i class="fas fa-users me-2"></i>Tim Eksekutif</h4>
        </div>
        <div class="card-body p-4">
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="team-member">
                        <img src="https://storage.googleapis.com/a1aa/image/team1.jpg" alt="CEO">
                        <h5 class="mt-3">John Doe</h5>
                        <p class="text-muted mb-0">Chief Executive Officer</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="team-member">
                        <img src="https://storage.googleapis.com/a1aa/image/team2.jpg" alt="Manager">
                        <h5 class="mt-3">Jane Smith</h5>
                        <p class="text-muted mb-0">General Manager</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="team-member">
                        <img src="https://storage.googleapis.com/a1aa/image/team3.jpg" alt="Chef">
                        <h5 class="mt-3">Michael Chen</h5>
                        <p class="text-muted mb-0">Executive Chef</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="team-member">
                        <img src="https://storage.googleapis.com/a1aa/image/team4.jpg" alt="HR">
                        <h5 class="mt-3">Sarah Johnson</h5>
                        <p class="text-muted mb-0">HR Director</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- History Timeline -->
    <div class="card">
        <div class="card-header">
            <h4 class="mb-0"><i class="fas fa-history me-2"></i>Perjalanan Kami</h4>
        </div>
        <div class="card-body p-4">
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <h4>2010</h4>
                        <p class="mb-0">Awal mula Restaurant Dapur Rasa didirikan</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <h4>2015</h4>
                        <p class="mb-0">Ekspansi dengan penambahan area outdoor dan ruang VIP</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <h4>2020</h4>
                        <p class="mb-0">Renovasi total dan peningkatan fasilitas</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <h4>2023</h4>
                        <p class="mb-0">Pencapaian status Restoran Terbaik</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Awards -->
    <div class="card">
        <div class="card-header">
            <h4 class="mb-0"><i class="fas fa-trophy me-2"></i>Penghargaan</h4>
        </div>
        <div class="card-body p-4">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="award-item">
                        <i class="fas fa-award fa-3x mb-3"></i>
                        <h5>Restoran Terbaik 2023</h5>
                        <p class="text-muted mb-0">Travel Awards Indonesia</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="award-item">
                        <i class="fas fa-star fa-3x mb-3"></i>
                        <h5>5 Bintang</h5>
                        <p class="text-muted mb-0">Luxury Dining Standards</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="award-item">
                        <i class="fas fa-trophy fa-3x mb-3"></i>
                        <h5>Service Excellence</h5>
                        <p class="text-muted mb-0">Hospitality Awards 2023</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('../INCLUDES/footer.php'); ?>