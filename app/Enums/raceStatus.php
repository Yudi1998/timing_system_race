<?php
namespace App/Enums;
enum raceStatus:string(
    case pending ='pending';
    case running ='running';
    case finished ='finished';
)