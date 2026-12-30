<?php
class FaqData {
    public static function items(string $role): array {
        $all = [
            "Student" => [
                ["How do I book a meal?", "Open Meals, choose a date (up to 7 days ahead) and press Book next to the meal. You can book only before the cut-off time."],
                ["Why does a meal say Closed?", "The cut-off time has passed. Bookings and cancellations close a few hours before each meal."],
                ["What does Time left mean?", "It counts down live to the cut-off time of that meal, so you know how long you have to book or cancel."],
                ["How do I cancel a meal?", "On the Meals page press Cancel next to a booked meal, before its cut-off time."],
                ["How is my bill calculated?", "Booked meals in the month multiplied by the rate of each meal. See the Bill page and pick a month."],
                ["How do I send a complaint?", "Open Complaints, choose a category, describe the problem (10 to 500 characters) and submit. The status updates when the warden works on it."],
                ["Why do I not see my room?", "The warden allocates rooms. Until that happens My room shows that no room is allocated."],
                ["What are the password rules?", "At least 8 characters with an uppercase letter, a lowercase letter, a digit and a special character."],
                ["I forgot my password. What do I do?", "A password reset page is not built yet. Please ask the hostel warden for help."],
                ["How do I log out?", "Press the Log out button at the bottom of the left menu."],
            ],
            "Warden" => [
                ["How do I add a room?", "On the Rooms page fill in the room number and capacity (1 to 6) and press Add room."],
                ["How do I allocate a room to a student?", "On the Students page choose a room from the list next to the student and press Allocate. Full rooms cannot be chosen."],
                ["Why can I not delete a room?", "A room with students in it cannot be deleted. Remove the students from it first."],
                ["How do I change meal rates or cut-off times?", "Open Meal settings, change the rate or the cut-off hours of a meal and press Save."],
                ["How do I update a complaint?", "Open Complaints, choose Pending, In Progress or Resolved in the list and press Update."],
                ["How do I get a monthly report?", "Open Reports, choose the month and press Show. Use Export CSV to download it."],
                ["What are the password rules?", "At least 8 characters with an uppercase letter, a lowercase letter, a digit and a special character."],
                ["I forgot my password. What do I do?", "A password reset page is not built yet. Please ask the hostel warden for help."],
                ["How do I log out?", "Press the Log out button at the bottom of the left menu."],
            ],
            "MessStaff" => [
                ["Where do I see how many meals to cook?", "Meal count shows the booked meals for today and tomorrow. Live count shows the same numbers updating automatically."],
                ["Live count says the socket server is OFF.", "The live numbers come from the Java socket server. Start it with run_server.bat and keep that window open."],
                ["Do cancelled meals count?", "No. Only meals that are still booked are counted."],
                ["What are the password rules?", "At least 8 characters with an uppercase letter, a lowercase letter, a digit and a special character."],
                ["I forgot my password. What do I do?", "A password reset page is not built yet. Please ask the hostel warden for help."],
                ["How do I log out?", "Press the Log out button at the bottom of the left menu."],
            ],
        ];
        return $all[$role] ?? [];
    }
}
