<?php
// Fixed FAQ content is intentionally kept on the server.
class FaqBot {
    private const COMMON = [
        ["What are the password rules?", "At least 8 characters with an uppercase letter, a lowercase letter, a digit and a special character.", ["password requirements", "password rules"]],
        ["I forgot my password. What do I do?", "A password reset page is not built yet. Please ask the hostel warden for help.", ["forgot password", "reset password"]],
        ["How do I log out?", "Press the Log out button at the bottom of the left menu.", ["logout", "sign out"]],
    ];

    private const BY_ROLE = [
        "Student" => [
            ["How do I book a meal?", "Open Meals, choose a date (up to 7 days ahead) and press Book next to the meal. You can book only before the cut-off time.", ["book a meal", "reserve a meal"]],
            ["Why does a meal say Closed?", "The cut-off time has passed. Bookings and cancellations close a few hours before each meal.", ["meal closed", "why is booking closed"]],
            ["What does Time left mean?", "It counts down live to the cut-off time of that meal, so you know how long you have to book or cancel.", ["time left", "countdown"]],
            ["How do I cancel a meal?", "On the Meals page press Cancel next to a booked meal, before its cut-off time.", ["cancel a meal", "cancel booking"]],
            ["How is my bill calculated?", "Booked meals in the month multiplied by the rate of each meal. See the Bill page and pick a month.", ["bill calculation", "meal bill"]],
            ["How do I send a complaint?", "Open Complaints, choose a category, describe the problem (10 to 500 characters) and submit. The status updates when the warden works on it.", ["send complaint", "submit complaint"]],
            ["Why do I not see my room?", "The warden allocates rooms. Until that happens My room shows that no room is allocated.", ["room not showing", "room allocation"]],
        ],
        "Warden" => [
            ["How do I add a room?", "On the Rooms page fill in the room number and capacity (1 to 6) and press Add room.", ["add room"]],
            ["How do I allocate a room to a student?", "On the Students page choose a room from the list next to the student and press Allocate. Full rooms cannot be chosen.", ["allocate room", "assign room"]],
            ["Why can I not delete a room?", "A room with students in it cannot be deleted. Remove the students from it first.", ["delete room"]],
            ["How do I change meal rates or cut-off times?", "Open Meal settings, change the rate or the cut-off hours of a meal and press Save.", ["change meal rates", "cutoff times", "meal settings"]],
            ["How do I update a complaint?", "Open Complaints, choose Pending, In Progress or Resolved in the list and press Update.", ["update complaint"]],
            ["How do I get a monthly report?", "Open Reports, choose the month and press Show. Use Export CSV to download it.", ["monthly report", "export report"]],
        ],
        "MessStaff" => [
            ["Where do I see how many meals to cook?", "Meal count shows the booked meals for today and tomorrow. Live count shows the same numbers updating automatically.", ["meal counts", "how many meals to cook"]],
            ["Live count says the socket server is OFF.", "The live numbers come from hostel_socket_service.php. Start it in Command Prompt and keep that window open.", ["socket server off", "live count offline"]],
            ["Do cancelled meals count?", "No. Only meals that are still booked are counted.", ["cancelled meals", "canceled meals count"]],
        ],
    ];

    public static function items(string $role): array {
        if (!isset(self::BY_ROLE[$role])) return [];
        return array_map(
            static fn(array $item): array => ["question" => $item[0], "answer" => $item[1]],
            array_merge(self::BY_ROLE[$role], self::COMMON)
        );
    }

    public static function answer(string $role, string $question): string {
        if (!isset(self::BY_ROLE[$role])) {
            return "I could not find a matching saved FAQ. Please choose one of the suggested questions.";
        }

        $needle = self::normalize($question);
        foreach (array_merge(self::BY_ROLE[$role], self::COMMON) as [$savedQuestion, $answer, $aliases]) {
            foreach (array_merge([$savedQuestion], $aliases) as $candidate) {
                if ($needle !== "" && $needle === self::normalize($candidate)) return $answer;
            }
        }
        return "I could not find a matching saved FAQ. Please choose one of the suggested questions.";
    }

    private static function normalize(string $text): string {
        return trim(preg_replace("/[^a-z0-9]+/i", " ", strtolower($text)));
    }
}
