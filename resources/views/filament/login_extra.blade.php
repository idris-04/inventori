<div id="slogan-box">
    <h2 id="welcome-text">
        <span class="inline-logo-text">
            <img src="/images/logo-kiri.png" alt="Logo Kiri" class="logo-inline">
            <span>Selamat Datang</span>
            <img src="/images/logo-kanan.jpg" alt="Logo Kanan" class="logo-inline">
        </span>
    </h2>
    <h3 id="slogan-title">UPTD Puskesmas Trimoharjo</h3>
    <p id="slogan-description">
        Unit Pelaksana Teknis Daerah OKU TIMUR, adalah unit pelayanan kesehatan masyarakat.
    </p>
</div>

<style>
body {
    background-image:
        linear-gradient(
            rgba(0, 0, 0, 0.3),
            rgba(0, 0, 0, 0.3)
        ),
        url('/images/background.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    margin: 0;
    height: 100vh;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: black;
}

#slogan-box {
    position: fixed;
    left: 200px;
    top: 250px;
    max-width: 600px;
    background: rgba(224, 247, 250, 0.75);
    border: 2px solid rgba(0, 105, 92, 0.6);
    border-radius: 15px;
    padding: 20px 40px;
    box-shadow: 0 8px 20px rgba(0, 105, 92, 0.2);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
}

#welcome-text {
    font-size: 2.4em;
    font-weight: 700;
    margin-bottom: 15px;
    color: black;
    text-align: center;
    text-shadow: 1px 1px 3px rgba(255, 255, 255, 0.7);
}

#slogan-title {
    font-size: 2.2em;
    font-weight: 700;
    margin-bottom: 15px;
    color: black;
    text-shadow: 1px 1px 2px rgba(255, 255, 255, 0.6);
}

#slogan-description {
    font-size: 1.1em;
    font-weight: 500;
    line-height: 1.5;
    color: black;
    text-shadow: 1px 1px 3px rgba(255, 255, 255, 0.5);
}

@media screen and (min-width: 1024px) {
    main {
        position: absolute;
        right: 100px;
    }

    main:before {
        content: "";
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(14, 8, 8, 0.3);
        border-radius: 12px;
        z-index: -9;
        transform: rotate(7deg);
    }
}

.inline-logo-text {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.logo-inline {
    width: 40px;
    height: auto;
    filter: drop-shadow(0 1px 3px rgba(0, 0, 0, 0.2));
}

</style>
