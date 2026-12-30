package hostelsocket;
import java.util.*;

// Supplies role-specific FAQ answers through the Java socket protocol.
public class FaqStore {
    private static final Map<String,List<String[]>> data = new HashMap<>();
    static {
        data.put("Student", Arrays.asList(
            new String[]{"How do I book a meal?","Open Meals, choose a date and press Book before cut-off."},
            new String[]{"How do I cancel a meal?","Open Meals and press Cancel before cut-off."},
            new String[]{"How is my bill calculated?","Booked meals are multiplied by the selected meal rates."},
            new String[]{"How do I submit a complaint?","Open Complaints, select a category and describe the issue."},
            new String[]{"How do I see my room?","Open My room to see your allocation and room details."},
            new String[]{"How do I log out?","Press Log out in the header."}
        ));
        data.put("Warden", Arrays.asList(
            new String[]{"How do I add a room?","Open Rooms, enter a room number and capacity."},
            new String[]{"How do I allocate a room?","Open Students, choose a room and press Allocate."},
            new String[]{"How do I update a complaint?","Open Complaints and choose a new status."},
            new String[]{"How do I set meal settings?","Open Meal settings and save the cut-off and rate."},
            new String[]{"How do I export a report?","Open Reports, choose a month and press Export CSV."},
            new String[]{"How do I log out?","Press Log out in the header."}
        ));
        data.put("MessStaff", Arrays.asList(
            new String[]{"Where do I see meal counts?","Open Meal count or Live count."},
            new String[]{"Why is Live count offline?","Start run_server.bat and keep the Java server open."},
            new String[]{"Do cancelled meals count?","No. Only booked meals are counted."},
            new String[]{"How do I see today's bookings?","Open Meal count and review Today."},
            new String[]{"How do I see tomorrow's bookings?","Open Meal count and review Tomorrow."},
            new String[]{"How do I log out?","Press Log out in the header."}
        ));
    }

    public static int count(String role) { return data.getOrDefault(role, Collections.emptyList()).size(); }

    public static String get(String role, int number) {
        List<String[]> items = data.getOrDefault(role, Collections.emptyList());
        if (number < 1 || number > items.size()) return "No such question~No answer available.";
        String[] item = items.get(number - 1);
        return item[0] + "~" + item[1];
    }
}
