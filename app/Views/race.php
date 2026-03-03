<!DOCTYPE html>
<html>
<head>
    <title>Race Timing System</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2>Race Timing System</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Waktu</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($participants as $p): ?>
                <tr>
                    <td><?= $p['participane_name'] ?></td>
                    <td id="timer-<?= $p['id'] ?>">00:00:00</td>
                    <td>
                        <button class="btn btn-success" id="startbtn" onclick="startRace(<?= $p['id'] ?>)">Start</button>
                        <button class="btn btn-danger" id="stopbtn" onclick="stopRace(<?= $p['id'] ?>)">Stop</button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <script>
        let timerInterval;
        let startTime;
        let elapsedPausedTime = 0;
        let display = document.GetElementById('timer');
        function startRace(id) {
            document.getElementById('startbtn') = true;
            document.getElementById('stopbtn') = false;
            timerInterval = setInterval (function(){
                    if (seconds === 60){
                        minutes++;
                        seconds = 0;
                    } 
                    if (minutes === 60){
                        hours++;
                        minutes = 0;
                    } 
                    let h = hours < 10 ? "0" + hours : hours;
                    let m = minutes < 10  ? "0" + minutes : minutes;
                    let s = seconds < 10 ? "0" + seconds : seconds;

                    dislpay.innerText = h + ":" + m + ":" + s;
            },1000);
        }
        function stopRace(id) {
            clearInterval(timerInterval);
            document.getElementById('startbtn') = false;
            doocument.getElementById('stopbtn') = true;
            let finalTime = display.innerText; 
        }
    </script>
</body>
</html>
