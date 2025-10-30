<?php 
//index.php 
include 'includes/config.php';
include 'includes/header.php';

// ambil semua project 
$result = mysqli_query($conn, "SELECT id, title, description, image, created_at FROM projects ORDER BY id DESC");
?> 
<section class="hero">
    <div class="hero-inner">
        <h2>Hello, im Nuril.</h2>
        <p class="lead">Backend Developer & UI/UX Designer - siswa SMK Hidayah yang ingin menjadi programmer.</p>
    </div>
</section> 

<section class="about">
 <div class="about-left">
 <img src="images/Beige Pink Simple Minimalist Cute Name Tag.jpg" alt="Foto Nuril" class="profile-pic">
 <div class="socials">
<span>Email: <a href="mailto:nurilnafisal@gmail.com">nurilnafisal@gmail.com</a></span>
<span>Wa: 088237063935</span>
<span>IG: nurilnafisall</span>
<span>GitHub: nuriln</span>
</div>
</div>
<div class="about-right">
    <h3>About Me</h3>
    <p>Saya Nuril Siswa SMK hidayah Yg ingi jadi Programmer</p>
</div>
</section>

<section class="portfolio">
    <h3 class="section-title">Portfolio</h3>
    <div class="grid">
<?php while ($row = mysqli_fetch_assoc($result)): ?>       
<article class="card">
    <?php if (!empty($row['image']) && file_exists('assets/images/' .
    $row['image'])): ?>
        <div class="card-media">
            <img src="assets/images/<?php echo htmlspecialchars($row['image']);
            ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
            </div>
            <?php else: ?>
            <div class="card-media noimg">
                <span>No image</span>
            </div>
            <?php endif; ?>
            <div class="card-body">
                <h4><?php echo htmlspecialchars($row['title']); ?></h4>
                <p class="muted"><?php echo 
                nl2br(htmlspecialchars($row['description'])); ?></p>
                <span class="meta"><?php echo htmlspecialchars($row['created_at']);
            ?></span>
        </div>
    </article>
    <?php endwhile; ?>
    </div>
    </section>

    <section class="contact">
    <h3 class="section-title">Contact Me</h3>
    <p>jika tertarik bekerja sama atau ingin bertanya, hubungi via email atau WA yang tercantum diatas.</p>
    </section>
    <?php
    include 'includes/footer.php';
?>