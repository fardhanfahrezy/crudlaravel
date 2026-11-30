        <!-- Footer -->
        <footer class="app-footer">
            <div class="float-end d-none d-sm-inline">AdminLTE 4</div>
            <strong>
                Copyright &copy; {{ date('Y') }}
                <a href="{{ route('dashboard') }}" class="text-decoration-none">CRUD Laravel</a>.
            </strong>
            All rights reserved.
        </footer>
    </div>
    <!-- ./app-wrapper -->

    <!-- OverlayScrollbars -->
    <script
        src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"
        crossorigin="anonymous"
    ></script>
    <!-- Popper.js for Bootstrap 5 -->
    <script
        src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        crossorigin="anonymous"
    ></script>
    <!-- Bootstrap 5 -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
        crossorigin="anonymous"
    ></script>
    <!-- AdminLTE v4 JS -->
    <script src="{{ asset('adminlte/js/adminlte.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebarWrapper = document.querySelector('.sidebar-wrapper');
            const isMobile = window.innerWidth <= 992;

            if (
                sidebarWrapper &&
                window.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
                !isMobile
            ) {
                window.OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
                    scrollbars: {
                        theme: 'os-theme-light',
                        autoHide: 'leave',
                        clickScroll: true,
                    },
                });
            }
        });
    </script>
    @yield('javascript')
</body>
</html>
