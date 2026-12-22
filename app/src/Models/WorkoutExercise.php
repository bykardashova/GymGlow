<?php

class WorkoutExercise
{
    public string $exercise_name = '';
    public ?int $id = null;
    public int $workout_id;
    public int $exercise_id;
    public int $sets;
    public int $reps;
    public float $weight;
    
}