<?php
 $linkloginonly = $_GET['linkloginonly'];
 $ip = $_GET['ip'];
 $mac = $_GET['mac'];
 $linkorig = $_GET['linkorig'];
 $linkstatus = $_GET['linkstatus'];
 $linklogin= $_GET['linklogin'];
?>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="pragma" content="no-cache" />
    <meta http-equiv="expires" content="-1" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="theme-color" content="#e8f2ff">
    <!--<title>JangkauNet Free Wifi - Mayapada Tower 1</title>-->
	<title>Selamat Datang Di JangkauNet Free Wifi</title>
    <link rel="stylesheet" href="css/style.css">
	<link rel="shortcut icon" href="img/ico.png" />
	<style>
	.video-overlay {
	  position: absolute;
	  inset: 0;
	  display: flex;
	  flex-direction: column;
	  justify-content: center;
	  align-items: center;
	  background: rgba(0, 0, 0, 0.1);
	  color: #ffffff;
	}
	</style>
</head>

<body>
    <main class="page-shell">
        <section class="portal-card" aria-labelledby="portal-title">
            <header class="brand">
                <img class="brand-logo" src="img/logo-jangkau.png" alt="JangkauNet">
            </header>

            <div class="brand-video">
                <video id="brand-video" loop playsinline preload="auto" disablepictureinpicture disableremoteplayback controlslist="nodownload nofullscreen noplaybackrate" oncontextmenu="return false;">
                    <source src="video/tvc-jangkau-subtitled-merger.mp4" type="video/mp4">
                    Browser Anda tidak mendukung pemutaran video.
                </video>
				<div class="video-overlay"></div>
                <button type="button" id="start-overlay" class="start-overlay">
                    <span class="start-icon">▶</span>
                    <span>Ketuk untuk mulai menonton</span>
                </button>
            </div>
            <progress class="video-progress" id="video-progress" max="25" value="0" aria-label="Durasi video yang sudah ditonton"></progress>

            <div class="content">
                <h4 id="brand-title">JangkauNet Free Wifi</h4>
				<h4 id="brand-subtitle">Internet cepat & IT solutions</h4>
                <p class="intro">Kini Hadir & Tersedia di <strong>Mayapada Tower 1</strong></p>

                <dl class="facts" aria-label="Akses gratis hingga 90 menit per sesi">
                    <div><dt>Biaya</dt><dd>Gratis</dd></div>
                    <div><dt>Durasi</dt><dd>90 menit per sesi</dd></div>
                </dl>

                <p class="video-instruction" id="video-instruction" role="status">Ketuk video, lalu tonton 10 detik untuk membuka tombol hubungkan atau akses Wi-Fi gratis.</p>

              
                <a id="connect-button" class="connect-button is-locked" aria-disabled="true" tabindex="-1" href="<?php echo $linkloginonly.'?dst='.$linkstatus.'&username=T-'.$mac;?>">
                    <span id="countdown-text" class="connect-label">25</span>
                </a>
                
                <section class="terms" aria-labelledby="terms-title">
                    <h2 id="terms-title">Syarat &amp; Ketentuan</h2>
                    <ul>
                        <li>JangkauNet Free WiFi dapat digunakan secara gratis di area publik Mayapada Tower 1.</li>
                        <li>Maksimal waktu penggunaan internet gratis adalah 90 menit per sesi login.</li>
                        <li>Kunjungi website kami untuk mendapatkan informasi menarik terkait layanan <a href="https://jangkaunet.com" target="_blank">JangkauNet</a>.</li>
                    </ul>
                </section>
            </div>

            <footer class="card-footer">
                <span>Butuh bantuan?</span>
				<a href="https://api.whatsapp.com/send?phone=6281317771136" target="_blank" class="btn btn-dark btn-lg text-3 font-weight-semibold px-4 py-3">Hubungi kami segera!</a>
            </footer>
        </section>
        <p class="page-caption">© Copyright <?php echo date("Y");?>. All Rights Reserved.</p>
    </main>

    <script>
        (function () {
            var video = document.getElementById('brand-video');
            var button = document.getElementById('connect-button');
            var progress = document.getElementById('video-progress');
            var instruction = document.getElementById('video-instruction');
            var startBtn = document.getElementById('start-overlay');
            var watchedSeconds = 0;
            var lastVideoTime = 0;
            var lastWallTime = 0;
            var isSeeking = false;
            var started = false;

            if (!video || !progress || !instruction || !startBtn) {
                return;
            }
			
			let sisaDetik = 25;
			const tampilanDetik = document.getElementById("countdown-text");

			const timer = setInterval(() => {
			  sisaDetik--;
			  tampilanDetik.textContent = sisaDetik;

			  if (sisaDetik <= 0) {
				clearInterval(timer);
				tampilanDetik.textContent = "Connect Free Wifi";
			  }
			}, 1000);
			
            function unlockButton() {
                if (!button) { return; }
                button.classList.remove('is-locked');
                button.setAttribute('aria-disabled', 'false');
                button.removeAttribute('tabindex');
            }

            function updateWatchProgress() {
                var now = performance.now();
                var currentVideoTime = video.currentTime;
                var elapsedWallTime = (now - lastWallTime) / 1000;
                var elapsedVideoTime = currentVideoTime - lastVideoTime;

                if (!video.paused && !isSeeking && elapsedVideoTime > 0 && elapsedVideoTime < 2) {
                    watchedSeconds = Math.min(25, watchedSeconds + Math.min(elapsedVideoTime, elapsedWallTime));
                    progress.value = watchedSeconds;
                }

                lastVideoTime = currentVideoTime;
                lastWallTime = now;

                if (watchedSeconds >= 25) {
                    unlockButton();
                    instruction.textContent = 'Siap! Hubungkan sekarang untuk mulai menggunakan Wi-Fi secara gratis.';
                }
            }
			
            function startVideo() {
                video.muted = true;
                var p = video.play();
                if (p && p.then) {
                    p.then(function () {
                        started = true;
                        startBtn.hidden = true;
                        instruction.textContent = 'Tonton video sampai bar penuh untuk membuka tombol hubungkan atau akses Wi-Fi gratis.';
                    }).catch(function () {
                        instruction.textContent = 'Video gagal diputar. Ketuk lagi untuk mencoba.';
                    });
                } else {
                    started = true;
                    startBtn.hidden = true;
                }
            }
			
            startBtn.addEventListener('click', startVideo);
		
			document.addEventListener('DOMContentLoaded', () => {
				startBtn.click();
			});
			
            video.addEventListener('playing', function () {
                lastVideoTime = video.currentTime;
                lastWallTime = performance.now();
            });
            video.addEventListener('seeking', function () {
                isSeeking = true;
            });
            video.addEventListener('seeked', function () {
                isSeeking = false;
                lastVideoTime = video.currentTime;
                lastWallTime = performance.now();
            });
            video.addEventListener('timeupdate', updateWatchProgress);
            video.addEventListener('error', function () {
                instruction.textContent = 'Video gagal dimuat. Muat ulang halaman untuk mencoba lagi.';
            });

            if (button) {
                button.addEventListener('click', function (event) {
                    if (watchedSeconds < 25) {
                        event.preventDefault();
                        instruction.textContent = started
                            ? 'Tonton 25 detik video sebelum terhubung.'
                            : 'Ketuk video dulu, lalu tonton 25 detik sebelum terhubung.';
                    }
                });
            }

            video.addEventListener('click', function () {
                if (started && video.paused) { video.play().catch(function () {}); }
            });
            document.addEventListener('visibilitychange', function () {
                if (started && !document.hidden && video.paused) { video.play().catch(function () {}); }
            });
        })();
    </script>
</body>

</html>