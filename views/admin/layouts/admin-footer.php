</div>
    </div>
  </div>
</main>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const burger = document.getElementById("adminBurger");
  const sidebar = document.getElementById("adminSidebar");
  const overlay = document.getElementById("adminOverlay");
  const closeBtn = document.getElementById("adminClose");

  if (!burger || !sidebar || !overlay) {
    return;
  }

  function openSidebar() {
    sidebar.classList.add("open");
    overlay.classList.add("show");
    document.body.classList.add("admin-menu-open");
  }

  function closeSidebar() {
    sidebar.classList.remove("open");
    overlay.classList.remove("show");
    document.body.classList.remove("admin-menu-open");
  }

  burger.addEventListener("click", openSidebar);
  overlay.addEventListener("click", closeSidebar);

  if (closeBtn) {
    closeBtn.addEventListener("click", closeSidebar);
  }

  sidebar.querySelectorAll("a").forEach(function (link) {
    link.addEventListener("click", function () {
      if (window.innerWidth <= 1100) {
        closeSidebar();
      }
    });
  });

  window.addEventListener("resize", function () {
    if (window.innerWidth > 1100) {
      closeSidebar();
    }
  });
});
</script>

<script src="/assets/js/toast.js?v=3"></script>
</body>
</html>
