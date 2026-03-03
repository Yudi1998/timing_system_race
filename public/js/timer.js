        let timerInterval;
        let seconds=0, minutes=0,hours=0;
        let display = document.getElementById('timer');
        function startRace() {
            document.getElementById('startbtn') = true;
            document.getElementById('stopbtn') = false;
            timerInterval = setInterval (function(){
                        seconds++;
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
        function stopRace() {
            clearInterval(timerInterval);
            document.getElementById('startbtn') = false;
            doocument.getElementById('stopbtn') = true;
            let finalTime = display.innerText; 
            let userId   = getElementById("user_id").value;
        }
        $.ajax({
            url:"<?php echo base_url(RaceController/save_times); ?>",
            type:"POST"
            data:{
                user_id : userId,
                time : finalTime
            },
            success : function(response){
                alert ("waktu berhasil disimpan: " + finalTime);
                },
                error : function(){
                alert("gagal meyimpan");
            }
        });