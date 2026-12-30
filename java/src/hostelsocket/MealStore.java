package hostelsocket;
import java.util.*;

// Stores live meal counts safely for all connected Java clients.
public class MealStore {
    private final Map<String, Map<String,Integer>> counts = new HashMap<>();

    public synchronized int book(String date, String meal) {
        Map<String,Integer> day = counts.computeIfAbsent(date, k -> new HashMap<>());
        int next = day.getOrDefault(meal, 0) + 1;
        day.put(meal, next);
        return next;
    }

    public synchronized int cancel(String date, String meal) {
        Map<String,Integer> day = counts.computeIfAbsent(date, k -> new HashMap<>());
        int next = Math.max(0, day.getOrDefault(meal, 0) - 1);
        day.put(meal, next);
        return next;
    }

    public synchronized String count(String date) {
        Map<String,Integer> day = counts.getOrDefault(date, new HashMap<>());
        return "Breakfast=" + day.getOrDefault("Breakfast",0)
             + ";Lunch=" + day.getOrDefault("Lunch",0)
             + ";Dinner=" + day.getOrDefault("Dinner",0);
    }
}
