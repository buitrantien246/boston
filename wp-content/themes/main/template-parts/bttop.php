<div id="bttop">
    <div class="icon d-flex align-center justify-center bg-brand-green">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="20" viewBox="0 0 18 20" fill="none">
            <path d="M10.4212 18.5714L10.4212 4.28571L15.1212 8.98571C15.254 9.11961 15.412 9.22589 15.5861 9.29842C15.7602 9.37094 15.9469 9.40828 16.1355 9.40828C16.3241 9.40828 16.5108 9.37094 16.6849 9.29842C16.859 9.22589 17.017 9.11961 17.1498 8.98571C17.4158 8.71805 17.5652 8.35598 17.5652 7.97857C17.5652 7.60116 17.4158 7.23909 17.1498 6.97143L11.0069 0.842857C10.4736 0.306303 9.74916 0.00318936 8.99263 -3.74718e-07C8.24105 0.00695186 7.52248 0.309777 6.99263 0.842857L0.849769 6.97143C0.717509 7.10463 0.61278 7.26257 0.54156 7.43624C0.470341 7.60991 0.434025 7.79591 0.434689 7.98362C0.435352 8.17133 0.472982 8.35707 0.545427 8.53023C0.617872 8.7034 0.723715 8.8606 0.856913 8.99286C0.990111 9.12512 1.14806 9.22985 1.32173 9.30107C1.4954 9.37228 1.6814 9.4086 1.86911 9.40794C2.05681 9.40727 2.24255 9.36965 2.41572 9.2972C2.58888 9.22476 2.74608 9.11891 2.87834 8.98571L7.56405 4.28571L7.56405 18.5714C7.56405 18.9503 7.71456 19.3137 7.98247 19.5816C8.25038 19.8495 8.61374 20 8.99263 20C9.37151 20 9.73487 19.8495 10.0028 19.5816C10.2707 19.3137 10.4212 18.9503 10.4212 18.5714Z" fill="white" />
        </svg>
    </div>
</div>
<style>
    #bttop {
        position: fixed;
        z-index: 980;
        bottom: 80px;
        right: 5%;
        display: none;
        background: var(--primary-color);
        border-radius: 100px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        cursor: pointer;
    }

    @media only screen and (max-width: 640px) {
        #bttop {
            right: 15px;
            bottom: 40px
        }
    }

    #bttop .icon {
        width: 48px;
        height: 48px;
        border-radius: 48px;
        overflow: hidden
    }

    @media only screen and (max-width: 640px) {
        #bttop .icon {
            width: 40px;
            height: 40px;
            padding: 14px
        }
    }
</style>
<script>
    // Helper functions với kiểm tra trạng thái
    function fadeIn(el) {
        if (!el || el.dataset.visible === "true") return;
        el.style.display = 'block';
        el.style.opacity = 0;
        let op = 0;
        el.dataset.visible = "true";
        const tick = () => {
            op += 0.15; // nhanh hơn một chút
            if (op >= 1) {
                el.style.opacity = 1;
            } else {
                el.style.opacity = op;
                requestAnimationFrame(tick);
            }
        };
        requestAnimationFrame(tick);
    }

    function fadeOut(el) {
        if (!el || el.dataset.visible === "false") return;
        let op = 1;
        el.dataset.visible = "false";
        const tick = () => {
            op -= 0.15;
            if (op <= 0) {
                el.style.opacity = 0;
                el.style.display = 'none';
            } else {
                el.style.opacity = op;
                requestAnimationFrame(tick);
            }
        };
        requestAnimationFrame(tick);
    }

    function scrollHandler() {
        const scrollTop = document.documentElement.scrollTop || document.body.scrollTop;
        const heightDoc = window.innerHeight;
        const bttop = document.getElementById('bttop');

        if (!bttop) return;

        if (scrollTop > heightDoc) {
            fadeIn(bttop);
        } else {
            fadeOut(bttop);
        }
    }

    // Khi DOM sẵn sàng
    document.addEventListener('DOMContentLoaded', function() {
        const bttop = document.getElementById('bttop');
        if (bttop) {
            bttop.style.opacity = 0;
            bttop.style.display = 'none';
            bttop.dataset.visible = "false"; // gán trạng thái ban đầu

            bttop.addEventListener('click', function(e) {
                e.preventDefault();
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        }

        scrollHandler();
        window.addEventListener('scroll', scrollHandler);
    });
</script>