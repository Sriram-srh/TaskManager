<header class="header">
    <h2 class="u-name">Task <b>Manager</b>
        <label for="checkbox">
            <i id="navbtn" class="fa fa-bars" aria-hidden="true"></i>
        </label>
    </h2>
    <span class="notification" id="notificationBtn">
        <i class="fa fa-bell" aria-hidden="true"></i>
        <span id="notificationNum"></span>
    </span>
</header>

<div class="notification-bar" id="notificationBar">
    <ul id="notifications"></ul>
</div>

<script>
    // Notification Toggle
    var openNotification = false;
    const notification = () => {
        let notificationBar = document.querySelector("#notificationBar");
        notificationBar.classList.toggle('open-notification');
        openNotification = !openNotification;
    };
    document.querySelector("#notificationBtn").addEventListener("click", notification);
</script>

<script src="https://code.jquery.com/jquery-2.2.4.min.js" 
    integrity="sha256-BbhdlvQf/xTY9gja0Dq3HiwQF8LaCRTXxZKRutelT44=" crossorigin="anonymous"></script>

<script>
    $(document).ready(function () {
        $("#notificationNum").load("app/notification-count.php");
        $("#notifications").load("app/notification.php");
    });
</script>
