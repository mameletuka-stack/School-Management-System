#!/bin/bash

# User database (Format: student_id:student_name:staff_id:staff_name)
declare -A users=(
    ["224401"]="Tumelo Moloi:S201:Miracle Musona (Ms)"
    ["224402"]="Relebohile Mona:S202:James Emmarson (Mr)"
    ["224404"]="Thato Matela:S203:Adel Patel (Mr)"
)

# Timetable data (Format: staff_id -> schedule)
declare -A timetable=(
    ["S201"]="Monday: Mathematics, Tuesday: Science, Wednesday: History"
    ["S202"]="Monday: English, Tuesday: Geography, Wednesday: Economics"
    ["S203"]="Monday: Physics, Tuesday: Chemistry, Wednesday: Biology"
)

echo ""
echo "***** Welcome to ABC Ltd. LMS *****"
echo ""
read -p "Enter Student ID: " student_id

# Authenticate user
if [[ ${users[$student_id]} ]]; then
    # Extract values safely without -r
    student_data="${users[$student_id]}"
    student_name=$(echo "$student_data" | cut -d ":" -f1)
    staff_id=$(echo "$student_data" | cut -d ":" -f2)
    staff_name=$(echo "$student_data" | cut -d ":" -f3)

    echo ""
    echo "***** Login successful! *****"
    echo ""
    echo "Student ID: **** $student_id ****"
    echo "Student Name: **** $student_name ****"
    echo "Assigned Staff ID: **** $staff_id ****"
    echo "Staff Name: **** $staff_name ****"
    echo ""
    echo "***** Timetable *****"
    echo ""
    echo "${timetable[$staff_id]}"
    echo ""
else
    echo ""
    echo "***** Student not found! *****"
    echo ""
fi