<div class="header">
    <h1>{{ $title ?? 'Dashboard' }}</h1>
    <div class="user-info" onclick="toggleDropdown()">
        <img src="https://ui-avatars.com/api/?name=Admin&background=6366F1&color=fff" alt="User">
        <span id="userName">Administrator</span>
        <div class="dropdown-menu" id="userDropdown">
            <a class="dropdown-item" href="{{ route('logout') }}">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </div>
</div>

<script>
    function toggleDropdown() {
        document.getElementById('userDropdown').classList.toggle('show');
    }
    
    // Close the dropdown if clicked outside
    window.onclick = function(event) {
        if (!event.target.matches('.user-info') && !event.target.matches('#userName') && !event.target.matches('.user-info img')) {
            var dropdowns = document.getElementsByClassName("dropdown-menu");
            for (var i = 0; i < dropdowns.length; i++) {
                var openDropdown = dropdowns[i];
                if (openDropdown.classList.contains('show')) {
                    openDropdown.classList.remove('show');
                }
            }
        }
    }
</script>
