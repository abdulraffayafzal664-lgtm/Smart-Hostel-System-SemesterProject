package hostelsocket;
import java.io.*;
import java.net.*;
import java.util.Arrays;
import java.util.regex.Pattern;

// Thread-per-client Java socket server.
public class Server {
    public static void main(String[] args) throws Exception {
        int port = 5000;
        String portEnv = System.getenv("SOCKET_PORT");
        if (portEnv != null && !portEnv.isEmpty()) port = Integer.parseInt(portEnv);
        MealStore meals = new MealStore();
        ServerSocket server = new ServerSocket(port);
        System.out.println("Hostel socket server listening on port " + port);
        while (true) {
            Socket socket = server.accept();
            new Thread(() -> handle(socket, meals)).start();
        }
    }

    private static void handle(Socket socket, MealStore meals) {
        try (BufferedReader in = new BufferedReader(new InputStreamReader(socket.getInputStream()));
             BufferedWriter out = new BufferedWriter(new OutputStreamWriter(socket.getOutputStream()))) {
            String line;
            while ((line = in.readLine()) != null) {
                int colon = line.indexOf(':');
                if (colon < 0) { out.write("ERR|invalid request\n"); out.flush(); continue; }
                int choice;
                try { choice = Integer.parseInt(line.substring(0, colon)); }
                catch (NumberFormatException e) { out.write("ERR|invalid choice\n"); out.flush(); continue; }
                String payload = line.substring(colon + 1);
                String[] parts = payload.isEmpty() ? new String[0] : payload.split(",", -1);
                String response;
                switch (choice) {
                    case 1: response = valid(parts) ? "OK|" + meals.book(parts[0], parts[1]) : "ERR|invalid book"; break;
                    case 2: response = valid(parts) ? "OK|" + meals.cancel(parts[0], parts[1]) : "ERR|invalid cancel"; break;
                    case 3: response = validDate(payload) ? meals.count(payload) : "ERR|invalid date"; break;
                    case 4: return;
                    case 5: response = "OK|" + FaqStore.count(payload); break;
                    case 6:
                        if (parts.length == 2) {
                            try { response = "OK|" + FaqStore.get(parts[0], Integer.parseInt(parts[1])); }
                            catch (NumberFormatException e) { response = "ERR|invalid faq"; }
                        } else response = "ERR|invalid faq";
                        break;
                    default: response = "ERR|unknown choice";
                }
                out.write(response + "\n"); out.flush();
            }
        } catch (Exception e) {
            System.err.println("Socket client error: " + e.getMessage());
        }
    }

    private static boolean valid(String[] parts) {
        return parts.length == 2 && validDate(parts[0])
            && Arrays.asList("Breakfast","Lunch","Dinner").contains(parts[1]);
    }

    private static boolean validDate(String date) {
        return Pattern.matches("\\d{4}-\\d{2}-\\d{2}", date);
    }
}
